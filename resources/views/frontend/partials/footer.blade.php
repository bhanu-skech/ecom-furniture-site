<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('furniture.name') }}" class="footer-logo">
            <p>
                {{ config('furniture.name') }} offers premium quality furniture for homes and offices,
                with practical designs for everyday comfort.
            </p>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('shop') }}">Shop</a></li>
                <li><a href="{{ route('categories') }}">Categories</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Categories</h4>
            <ul>
                @forelse($footerCategories ?? [] as $category)
                <li><a href="{{ route('shop', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
                @empty
                <li><a href="{{ route('categories') }}">Browse categories</a></li>
                @endforelse
            </ul>
        </div>

        <div class="footer-col">
            <h4>Contact Us</h4>
            <p><i class="bi bi-geo-alt"></i> {{ config('furniture.address') }}</p>
            <p><i class="bi bi-telephone"></i> <a href="tel:+{{ config('furniture.phone_raw') }}">{{ config('furniture.phone') }}</a></p>
            <p><i class="bi bi-whatsapp"></i> <a href="{{ config('furniture.whatsapp') }}" target="_blank" rel="noopener">WhatsApp Chat</a></p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} {{ config('furniture.name') }}. All rights reserved.</p>
    </div>
</footer>
