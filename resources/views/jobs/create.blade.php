<x-layout>
    <x-page-heading class="mb-6">Create New Job</x-page-heading>
    <x-forms.form method="POST" action="/jobs">
        <x-forms.input name="title" label="title" placeholder="CEO" />
        <x-forms.input name="salary" label="salary" placeholder="$90,000 USD" />
        <x-forms.input name="location" label="location" placeholder="Winter park, Florida" />

        <x-forms.select name="schedule" label="schedule">
            <option>Full time</option>
            <option>Part time</option>
        </x-forms.select>

        <!-- Job page or URL -->
        <x-forms.input name="url" label="url" placeholder="https://laravel.com/docs/12.x/validation#validating-passwords" />
        <x-forms.checkbox label="Feature (Costs extra)" name="featured" value="1"/>

        <x-forms.divider />

        <!-- tag -->
        <x-forms.input name="tags" label="Tags (comma separated)" placeholder="laracast, video, education" />


        <x-forms.button>Publish</x-forms.button>
    </x-forms.form>
</x-layout>