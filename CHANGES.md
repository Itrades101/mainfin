# CHANGES

## Summary
This update fixes the local/domestic transfer authentication flow so it now uses **only** the user's transaction PIN and an **email OTP**.

## What was removed
- Local transfer backend validation and payload handling for **SWIFT/BIC/IBAN** fields.
- Local transfer UI field for **SWIFT Code**.
- Local beneficiary edit/save handling that allowed SWIFT/IBAN data to remain attached to local beneficiaries.
- Local transfers passing through extra verification-code branches intended for other transfer types.

## What was added
- Local transfer authentication now always follows **PIN -> email OTP -> transfer processing**.
- Backwards-compatible PIN verification that supports both **hashed PINs** and legacy plain-text values during comparison.
- Local-transfer-specific **rate limiting** for invalid PIN and OTP attempts.
- Local-transfer-specific **OTP expiration** handling with clear user-facing error messages for expired or invalid OTPs.
- Session cleanup after a successful transfer to prevent replay of an approved local transfer payload.

## Updated files
- `app/Http/Controllers/User/WithdrawalController.php`
- `app/Http/Controllers/User/BeneficiaryController.php`
- `resources/views/user/localtransfer.blade.php`
- `resources/views/user/beneficiaries/edit.blade.php`

## Notes
- International transfer logic was left intact.
- Domestic transfers may still use an optional **routing number**, which is a local identifier and not an international banking code.
