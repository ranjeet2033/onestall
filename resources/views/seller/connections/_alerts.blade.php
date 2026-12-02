@if(session('success'))
    <x-alert type="success" dismissible>{{ session('success') }}</x-alert>
@endif

@if(session('info'))
    <x-alert type="info" dismissible>{{ session('info') }}</x-alert>
@endif

@if(session('error'))
    <x-alert type="danger" dismissible>{{ session('error') }}</x-alert>
@endif

@if($errors->any())
    <x-alert type="danger" title="Please check the highlighted fields" dismissible>
        <ul class="list-disc pl-4 space-y-0.5 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif

@if(isset($stores) && $stores->isEmpty())
    <x-alert type="warning" title="No Store Outlet Found">
        Create your first store / outlet hub before linking an external website or uploading catalog feeds.
        <a href="{{ route('seller.stores.create') }}" class="font-bold underline ml-1">Create Store Outlet →</a>
    </x-alert>
@endif
