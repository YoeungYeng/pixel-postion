@props(['job'])

<section>
    <x-panel>
        <div class="flex justify-start gap-4">
           <div class="w-[100px] h-[120px] object-contain">
               <x-employee-logo :employee="$job->employee" :width="90" alt="logo"/>
           </div>

            <div class="flex-col gap-x-3 items-start space-y-3 justify-start py-6">
                <a href="#" class="text-gray-400 mt-4"> {{ $job->employee->name }} </a>
                <h1 class="text-xl font-bold">
                    <a href="{{ $job->url }}">
                        {{ $job->title }}
                    </a>
                </h1>
                <p class="text-gray-400 mt-auto"> {{ $job->salary }} </p>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <div class="flex flex-wrap gap-2">
                @foreach($job->tags as $tag)
                    <x-tag :$tag/>
                @endforeach

            </div>

        </div>
    </x-panel>
</section>
