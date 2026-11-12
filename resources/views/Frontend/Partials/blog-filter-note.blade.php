@if (request()->hasAny(['category', 'tag', 's']))
    <div class="row"><div class="col-12" style="margin-bottom:30px">
        <p style="font-size:18px">
            @if (request('category')) Category: <strong>{{ request('category') }}</strong> @endif
            @if (request('tag')) Tag: <strong>{{ request('tag') }}</strong> @endif
            @if (request('s')) Search: <strong>{{ request('s') }}</strong> @endif
            &nbsp;&middot;&nbsp; <a href="{{ route('blog') }}">Clear filters</a>
        </p>
    </div></div>
@endif
