@props(['product', 'size' => 'sm'])

@php($contact = $product->sellerContact())

{{-- Contact buttons shown in place of a price on service listings.
     Always one row. The buttons shrink to fit the card: the label is shortened
     ("Call Seller" -> "Call") when the card is narrow. --}}
@once
    <style>
        .seller-contact {
            container-type: inline-size;
            width: 100%;
        }

        .seller-contact .btn {
            flex: 1 1 0;
            min-width: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .35rem;
            white-space: nowrap;
            padding-left: .5rem;
            padding-right: .5rem;
        }

        .seller-contact .btn-sm {
            font-size: .8rem;
        }

        /* narrow cards (mobile two-column grid) */
        @container (max-width: 260px) {
            .seller-contact .sc-extra {
                display: none;
            }

            .seller-contact .btn {
                padding-left: .35rem;
                padding-right: .35rem;
            }
        }
    </style>
@endonce

<div {{ $attributes->merge(['class' => 'seller-contact d-flex gap-2 flex-nowrap']) }}>
    @if ($contact->isAvailable())
        @if ($contact->phoneUrl())
            <a href="{{ $contact->phoneUrl() }}" class="btn btn-outline-success btn-{{ $size }}">
                <i class="bi bi-telephone"></i> <span>Call<span class="sc-extra"> Seller</span></span>
            </a>
        @endif
        @if ($contact->whatsappUrl())
            <a href="{{ $contact->whatsappUrl('Hi, I am interested in your service: '.$product->title) }}"
                target="_blank" rel="noopener" class="btn btn-success btn-{{ $size }}">
                <i class="bi bi-whatsapp"></i> <span>WhatsApp</span>
            </a>
        @endif
    @else
        <span class="text-muted small">Contact seller</span>
    @endif
</div>
