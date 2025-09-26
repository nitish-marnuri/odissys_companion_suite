@if (isset($errors) && $errors->any())
    <x-alert {{ $attributes }} type="error" :messages="$errors->all()" />
@endif
