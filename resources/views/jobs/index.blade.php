@props(['job'])
<x-layout>
    <div class="space-y-10">
        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Let's Find Your Next Job</h1>
            <!-- <form method="" action="" class=" mt-6">
                <input type="text" placeholder="Web developer...." class="rounded-xl bg-white/5 border-white/10 px-5 py-4 w-full max-w-xl">
            </form> -->
            <x-forms.form action="/search" class="mt-6">
                <x-forms.input :label="false" name="q" placeholder="Web developer....."></x-forms.input>
            </x-forms.form>
        </section>
        <section class="pt-10">
            <x-section-heading>Featured Jobs</x-section-heading>
            <div class="grid lg:grid-cols-3 gap-8 mt-6">
                @foreach ($featuredJob as $job)
                     <x-job-card :job="$job"/>
                @endforeach
            </div>
        </section>
        <section>
            <x-section-heading>Tags</x-section-heading>
            <div>
                @foreach ($tags as $tag)
                  <x-tag :tag="$tag"/>  
                @endforeach
                
            </div>
        </section>
        <section>
            <x-section-heading>Recent Jobs</x-section-heading>
            <div class="space-y-6 mt-6">
                @foreach ($unfeaturedJob as $job)
                     <x-job-card-wide :job="$job"/>
                @endforeach
               
                
            </div>
        </section>
    </div>
</x-layout>