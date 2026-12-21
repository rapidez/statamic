<div role="status" v-if="success">
    <x-rapidez::prose>
        @if ($submissionText)
            {!! $submissionText !!}
        @else
            <p>@lang('Thank you, we have received your message.')</p>
        @endif
    </x-rapidez::prose>
</div>
