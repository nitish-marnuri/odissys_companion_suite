<!-- resources/views/emails/safeguarding-disclosure.blade.php -->

<x-mail::message>
# New safeguarding disclosure

A new safeguarding disclosure has been submitted for a participant at your school.

Please follow the link below to view the disclosure and take any necessary action.

<x-mail::button :url="$link">
View disclosure
</x-mail::button>

</x-mail::message>
