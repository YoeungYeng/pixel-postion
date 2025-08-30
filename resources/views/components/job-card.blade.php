@props(['job'])

<section>

    <x-panel>
        {{-- Author --}}
        <div class="text-sm text-gray-300 "> {{ $job->employee->name }} </div>

        {{-- Title & Salary --}}
        <div class="flex flex-col items-center text-center py-6">
            <h1 class="text-2xl font-bold">
                <a href="{{ $job->url }}">
                    {{ $job->title }}
                </a>
            </h1>
            <p class="text-gray-400 mt-2"> {{ $job->salary }} </p>
        </div>

        {{-- Tags + Logo --}}
        <div class="flex items-center justify-between">
            <div class="flex flex-wrap gap-2">
                @foreach($job->tags as $tag)
                    <x-tag :tag="$tag" size="small"/>
                @endforeach


            </div>

            <x-employee-logo :employee="$job->employee" :width="30"/>
        </div>
    </x-panel>
</section>
