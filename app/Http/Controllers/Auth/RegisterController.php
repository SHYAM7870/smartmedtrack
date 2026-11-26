<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DistributorProfile;
use App\Models\ManufacturerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $role = $request->input('role', 'manufacturer');

        // Disallow public Admin/Authority registration
        if ($role === 'admin' || $role === 'authority') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin and Authority accounts are restricted and require administrative authorization.',
                    'errors' => ['role' => ['Authority accounts require administrative authorization.']]
                ], 422);
            }

            return back()->withErrors(['role' => 'Admin and Authority accounts require administrative authorization.'])->withInput();
        }

        if (!in_array($role, ['manufacturer', 'distributor', 'pharmacy', 'distributor_pharmacy'])) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid registration role selected.',
                    'errors' => ['role' => ['Invalid registration role selected.']]
                ], 422);
            }

            return back()->withErrors(['role' => 'Invalid registration role selected.'])->withInput();
        }

        // Account & password validation
        $commonRules = [
            'role' => ['required', 'string'],
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
            'license_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'registration_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];

        $messages = [
            'first_name.required' => 'First Name is required.',
            'last_name.required' => 'Last Name is required.',
            'email.required' => 'Email Address is required.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'terms.accepted' => 'You must agree to the Terms of Service and Privacy Policy.',
            'license_document.mimes' => 'License document must be a PDF, JPG, JPEG, or PNG file.',
            'license_document.max' => 'License document must not exceed 5MB.',
            'registration_document.mimes' => 'Registration document must be a PDF, JPG, JPEG, or PNG file.',
            'registration_document.max' => 'Registration document must not exceed 5MB.',
        ];

        try {
            return DB::transaction(function () use ($request, $role, $commonRules, $messages) {
                // File uploads handling
                $uploadedDocs = [];
                if ($request->hasFile('license_document')) {
                    $file = $request->file('license_document');
                    $ext = in_array(strtolower($file->getClientOriginalExtension()), ['pdf', 'jpg', 'jpeg', 'png']) ? strtolower($file->getClientOriginalExtension()) : 'pdf';
                    $filename = time() . '_lic_' . Str::random(8) . '.' . $ext;
                    $file->storeAs('documents', $filename, 'public');
                    $uploadedDocs[] = 'documents/' . $filename;
                }
                if ($request->hasFile('registration_document')) {
                    $file = $request->file('registration_document');
                    $ext = in_array(strtolower($file->getClientOriginalExtension()), ['pdf', 'jpg', 'jpeg', 'png']) ? strtolower($file->getClientOriginalExtension()) : 'pdf';
                    $filename = time() . '_reg_' . Str::random(8) . '.' . $ext;
                    $file->storeAs('documents', $filename, 'public');
                    $uploadedDocs[] = 'documents/' . $filename;
                }

                $docsString = !empty($uploadedDocs) ? implode(',', $uploadedDocs) : null;

                if ($role === 'manufacturer') {
                    $orgRules = array_merge($commonRules, [
                        'company_name' => ['required', 'string', 'max:255'],
                        'license_number' => ['required', 'string', 'max:255'],
                        'registration_number' => ['required', 'string', 'max:255'],
                        'address' => ['required', 'string'],
                        'city' => ['required', 'string', 'max:100'],
                        'state' => ['required', 'string', 'max:100'],
                        'pin_code' => ['required', 'string', 'max:30'],
                    ]);

                    $messages = array_merge($messages, [
                        'company_name.required' => 'Organization / Company Name is required.',
                        'license_number.required' => 'Manufacturing License Number is required.',
                        'registration_number.required' => 'Company Registration Number is required.',
                        'address.required' => 'Address is required.',
                        'city.required' => 'City is required.',
                        'state.required' => 'State is required.',
                        'pin_code.required' => 'Postal / PIN Code is required.',
                    ]);

                    $validated = $request->validate($orgRules, $messages);

                    $user = User::create([
                        'first_name' => $validated['first_name'],
                        'last_name' => $validated['last_name'],
                        'name' => trim($validated['first_name'] . ' ' . $validated['last_name']),
                        'email' => $validated['email'],
                        'phone' => $validated['phone'] ?? null,
                        'password' => $validated['password'],
                        'role' => 'manufacturer',
                        'status' => 'pending',
                    ]);

                    ManufacturerProfile::create([
                        'user_id' => $user->id,
                        'company_name' => $validated['company_name'],
                        'license_number' => $validated['license_number'],
                        'registration_number' => $validated['registration_number'],
                        'address' => $validated['address'],
                        'city' => $validated['city'],
                        'state' => $validated['state'],
                        'pin_code' => $validated['pin_code'],
                        'factory_location' => $request->input('factory_location', $validated['address']),
                        'official_email' => $request->input('official_email', $validated['email']),
                        'contact_number' => $validated['phone'] ?? null,
                        'documents' => $docsString,
                    ]);
                } else {
                    // Distributor or Pharmacy
                    $orgType = ($role === 'pharmacy') ? 'pharmacy' : 'distributor';
                    $orgName = $request->input('organization_name') ?? $request->input('company_name') ?? $request->input('pharmacy_name');
                    $request->merge(['organization_name' => $orgName, 'organization_type' => $orgType]);

                    $orgRules = array_merge($commonRules, [
                        'organization_name' => ['required', 'string', 'max:255'],
                        'organization_type' => ['required', 'in:distributor,pharmacy'],
                        'license_number' => ['required', 'string', 'max:255'],
                        'address' => ['required', 'string'],
                        'city' => ['required', 'string', 'max:100'],
                        'state' => ['required', 'string', 'max:100'],
                        'pin_code' => ['required', 'string', 'max:30'],
                    ]);

                    $messages = array_merge($messages, [
                        'organization_name.required' => ($orgType === 'pharmacy' ? 'Pharmacy Name' : 'Organization Name') . ' is required.',
                        'license_number.required' => ($orgType === 'pharmacy' ? 'Pharmacy License Number' : 'Distributor License Number') . ' is required.',
                        'address.required' => 'Address is required.',
                        'city.required' => 'City is required.',
                        'state.required' => 'State is required.',
                        'pin_code.required' => 'Postal / PIN Code is required.',
                    ]);

                    $validated = $request->validate($orgRules, $messages);

                    $user = User::create([
                        'first_name' => $validated['first_name'],
                        'last_name' => $validated['last_name'],
                        'name' => trim($validated['first_name'] . ' ' . $validated['last_name']),
                        'email' => $validated['email'],
                        'phone' => $validated['phone'] ?? null,
                        'password' => $validated['password'],
                        'role' => 'distributor_pharmacy',
                        'status' => 'pending',
                    ]);

                    DistributorProfile::create([
                        'user_id' => $user->id,
                        'organization_name' => $validated['organization_name'],
                        'organization_type' => $orgType,
                        'license_number' => $validated['license_number'],
                        'address' => $validated['address'],
                        'city' => $validated['city'],
                        'state' => $validated['state'],
                        'pin_code' => $validated['pin_code'],
                    ]);
                }

                $registrationId = 'SMT-REG-' . strtoupper(substr(md5($user->id . '_' . time()), 0, 8));

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'registration_id' => $registrationId,
                        'user_id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => ucfirst($role),
                        'status' => 'PENDING VERIFICATION',
                        'message' => 'Your registration has been submitted for verification. Our authorized team will review your organization details and documents.'
                    ]);
                }

                return redirect()->route('login')->with('success_message', 'Registration submitted successfully (ID: ' . $registrationId . '). Your account is waiting for administrator approval.');
            });
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please check the entered information and correct any validation errors.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration failed: ' . $e->getMessage()
                ], 500);
            }
            return back()->withErrors(['registration_error' => 'Registration failed: ' . $e->getMessage()])->withInput();
        }
    }
}
