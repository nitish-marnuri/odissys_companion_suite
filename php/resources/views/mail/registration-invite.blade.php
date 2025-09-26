<!-- resources/views/emails/registration-invite.blade.php -->

<x-mail::message>
# Account registration

Hello, {{ $name }}.

You have been invited to register for an ODISSYS account.

Please click on the link below to proceed with the registration process.

<x-mail::button :url="$link">
Complete registration
</x-mail::button>

</x-mail::message>
