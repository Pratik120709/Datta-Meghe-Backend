<div>
    <div class="card">
        <div class="card-body">
            <h4>{{ $heading }}</h4>

            <div class="row mt-4">
                @forelse($cards as $card)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 shadow-sm">

                            @if (!empty($card['image']))
                                <img src="{{ asset('storage/' . $card['image']) }}" class="card-img-top"
                                    alt="{{ $card['title'] }}">
                            @endif

                            <div class="card-body text-center">
                                <h6>{{ $card['title'] }}</h6>

                                @if (!empty($card['slug']))
                                    {{-- <a
                                        href="{{ route('super.posts.subpage', [
                                            'page' => $page_id,
                                            'section' => $section_key,
                                            'slug' => $card['slug'],
                                        ]) }}">
                                        View
                                    </a> --}}
                                    <a href="{{ route('super.posts.subpage', [
                                        'page' => $page_id,
                                        'section' => $section_key,
                                        'slug' => $card['slug'],
                                    ]) }}"
                                        class="btn btn-sm btn-success">
                                        Manage Sub Page
                                    </a>
                                @endif


                            </div>
                        </div>
                    </div>
                @empty
                    <p>No cards found</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
