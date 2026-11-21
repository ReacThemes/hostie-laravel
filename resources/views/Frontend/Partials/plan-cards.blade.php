{{-- Pricing cards. $plans = list of plans edited in the admin (Pricing Plans tab). --}}
@php $sym = cms('global.currency.symbol'); @endphp
@foreach ((array) $plans as $plan)
    @php
        $features = array_values(array_filter((array) ($plan['features'] ?? []), fn ($f) => filled($f['text'] ?? '')));
        $more = array_values(array_filter((array) ($plan['more_features'] ?? []), fn ($f) => filled($f['text'] ?? '')));
    @endphp
    <!-- single card -->
    <div class="col-lg-3 col-md-6 col-sm-6">
        <div class="card-plan{{ ! empty($plan['highlight']) ? ' active' : '' }}">
            <div class="card-plan__package">
                @if (filled($plan['icon'] ?? ''))
                    <div class="icon">
                        <img src="{{ cms_img($plan['icon']) }}" height="30" width="30" alt="">
                    </div>
                @endif
                <h4 class="package__name">{{ $plan['name'] ?? '' }}</h4>
            </div>
            <p class="card-plan__desc">{{ $plan['description'] ?? '' }}</p>
            <div class="card-plan__offer">
                @if (filled($plan['old_price'] ?? ''))
                    <span class="past-price"><span class="currency-symbol">{{ $sym }}</span><span rt-price>{{ $plan['old_price'] }}</span></span>
                @endif
                @if (filled($plan['badge'] ?? ''))
                    <span class="offer-given">{{ $plan['badge'] }}</span>
                @endif
            </div>
            <h5 class="card-plan__price">
                <sup class="currency-symbol">{{ $sym }}</sup> <span rt-price>{{ $plan['price'] ?? '' }}</span><sub>{{ $plan['period'] ?? '' }}</sub>
            </h5>
            <div class="card-plan__cartbtn">
                <a href="{{ cms_url($plan['button_url'] ?? '#') }}">{{ $plan['button_label'] ?? '' }}</a>
            </div>
            @if (filled($plan['renew_price'] ?? '') || filled($plan['renew_text'] ?? ''))
                <p class="card-plan__renew-price">
                    @if (filled($plan['renew_price'] ?? ''))<span class="currency-symbol">{{ $sym }}</span> <span rt-price>{{ $plan['renew_price'] }}</span>@endif
                    {{ $plan['renew_text'] ?? '' }}
                </p>
            @endif
            <div class="card-plan__feature">
                <ul class="card-plan__feature--list">
                    @foreach ($features as $f)
                        <li class="card-plan__feature--list-item">
                            <span class="text"><i class="fa-regular {{ ($f['included'] ?? true) ? 'fa-check' : 'fa-xmark' }}"></i> {{ $f['text'] }}</span>
                            @if (filled($f['tip'] ?? ''))
                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ $f['tip'] }}"><i class="fa-light fa-circle-question"></i></span>
                            @endif
                        </li>
                    @endforeach
                    @if (count($more))
                        <li class="card-plan__feature--list-trigered">
                            <span class="text">{{ $plan['more_label'] ?? 'More Features' }} <i class="fa-sharp fa-regular fa-chevron-down"></i></span>
                        </li>
                    @endif
                </ul>
                @if (count($more))
                    <ul class="card-plan__feature--list more__feature">
                        @foreach ($more as $f)
                            <li class="card-plan__feature--list-item">
                                <span class="text"><i class="fa-regular {{ ($f['included'] ?? true) ? 'fa-check' : 'fa-xmark' }}"></i> {{ $f['text'] }}</span>
                                @if (filled($f['tip'] ?? ''))
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ $f['tip'] }}"><i class="fa-light fa-circle-question"></i></span>
                                @endif
                            </li>
                        @endforeach
                        <li class="card-plan__feature--list-trigered">
                            <span class="text">{{ $plan['less_label'] ?? 'See less Features' }} <i class="fa-sharp fa-regular fa-chevron-up"></i></span>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    </div>
    <!-- single card end -->
@endforeach
