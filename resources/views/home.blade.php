<x-layout>
    <x-slot:title>
        Welcome
</x-slot:title>
    <div class="max-w-2xl mx-auto">
        @foreach ($lar_prac as $larp) 
            <div class="card bg-base-100 shadow mt-8">
                <div class="card-body">
                    <div>
                        <div class="font-semibold">{{ $larp['author'] }}</div>
                        <div class="mt-1">{{ $larp['message'] }}</div>
                        <div class="text-sm text-gray-500 mt-2">{{ $larp['time'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </x-layout>