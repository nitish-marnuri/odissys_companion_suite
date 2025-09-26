<!-- resources/views/emails/term-report.blade.php -->

<x-mail::message>
# End of term report

A new report has been published for your school, covering the period:

{{ $period }}

To access the report, follow the link below.

<x-mail::button :url="$link">
    View report
</x-mail::button>

</x-mail::message>
