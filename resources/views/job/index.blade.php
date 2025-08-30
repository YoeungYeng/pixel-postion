<x-layout>
    <div class="space-y-10">
        {{-- forms search --}}
        <section class="text-center">
            <h1 class="text-2xl mb-4">
                Let's Find Your Next Jobs
            </h1>
            <form action="/search">
                <input type="text" name="q" placeholder="Web Developer" class="border-white/5 bg-white/10 px-5 py-4 w-full rounded-xl"/>
            </form>
        </section>
        <section>
            <x-section-heading>
                Featured Jobs
            </x-section-heading>
            <div class="grid lg:grid-cols-3  gap-8">
                @foreach($featuredJobs as $job)
                    <x-job-card :$job/>
                @endforeach

            </div>
        </section>
        <section>
            <x-section-heading>
                Tag
            </x-section-heading>
            <div class="space-x-2 mt-2 mb-10">
               @foreach($tags as $tag)
                    <x-tag size="small" :$tag />
               @endforeach

            </div>
        </section>
        <section>
            <x-section-heading>
                Recent Jobs
            </x-section-heading>
            <div class="mt-5 space-y-6 ">
                @foreach($jobs as $job)
                    <x-job-card-wide :$job />
                @endforeach

            </div>

        </section>


    </div>

</x-layout>
