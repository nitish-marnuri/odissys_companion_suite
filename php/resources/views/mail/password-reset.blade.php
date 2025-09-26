<!-- resources/views/emails/password-reset.blade.php -->

<x-mail::message>
# Password reset

Hello, {{ $name }}.

A password reset has been requested for your ODISSYS account.

Please click on the link below to create a new password.

If you did not request this password reset, please contact your system administrator.

<x-mail::button :url="$link">
Reset password
</x-mail::button>

</x-mail::message>
