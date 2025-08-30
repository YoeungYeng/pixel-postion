<x-layout>
    <div class="p-4">
        <x-page-heading> Create Job </x-page-heading>
        <x-forms.form action="/job" method="POST">
            <x-forms.input label="Title" name="title" placeholder="CEO" />
            <x-forms.input label="Salary" name="salary" placeholder="$90,000 USD" />
            <x-forms.input label="Location" name="location" placeholder="Prey Veng" />
            <x-forms.select label="Schedule" name="schedule">
                <option>Part Time</option>
                <option>Full Time</option>
            </x-forms.select>
            <x-forms.input label="URL" name="url" placeholder="https://acme.com/jobs/ceo-wanted" />
            <x-forms.checkbox label="Feature (Costs Extra)" name="featured" />

            <x-forms.divide />
            <x-forms.input label="Tags (comma separated)" name="tags" placeholder="YOEUNG YENG, video, education" />
            <x-forms.button> Publish </x-forms.button>
        </x-forms.form>
    </div>
</x-layout>
