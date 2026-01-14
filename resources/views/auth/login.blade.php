<x-layout>
    <x-page-heading>Log In</x-page-heading>

    <x-forms.form method="POST" action="/login" enctype="multipart/form-data">
        <x-forms.input label="Email" name="email" type="email" />
        <x-forms.input label="password" name="password" type="password" />

        <x-forms.button>Login</x-forms.button>
        </x-form.form>
</x-layout>