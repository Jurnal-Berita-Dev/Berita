@if($ad)
    @include('components.ad-slot-inner', ['ad' => $ad, 'wrapperClass' => $wrapperClass])
@endif
