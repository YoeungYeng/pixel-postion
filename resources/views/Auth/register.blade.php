<x-layout>
    <div class="w-full shadow p-10">
        <x-page-heading> Register</x-page-heading>

        <x-forms.form action="/register" method="POST" enctype="multipart/form-data">
            <x-forms.input label="Name" name="name" type="text"/>
            <x-forms.input label="Email" name="email" type="email"/>
            <x-forms.input label="Password" name="password" type="password"/>
            <x-forms.input label="Confirm" name="password_confirmation" type="password"/>
            <x-forms.divide/>
            {{--name employee--}}
            <x-forms.input label="Employee Name" name="name" type="text" />
            <x-forms.input label="Employee Logo" name="logo" type="file" />
            <x-forms.button> Create Account</x-forms.button>
        </x-forms.form>
    </div>
</x-layout>
