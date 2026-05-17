<header class="admin-topbar">

    <!-- LEFT -->
    <div class="topbar-left">
        <h4 class="page-title">Dashboard</h4>
    </div>

    <!-- RIGHT -->
    <div class="topbar-right">

        <!-- NOTIFICATION -->
        <div class="notification-menu dropdown">
            <button class="topbar-icon" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                aria-expanded="false" title="Notifications">
                <i class="bi bi-bell"></i>
                @if(($unreadContactCount ?? 0) > 0)
                <span class="dot"></span>
                <span class="notification-count">{{ $unreadContactCount }}</span>
                @endif
            </button>

            <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                <div class="notification-head">
                    <strong>Notifications</strong>
                    @if(($unreadContactCount ?? 0) > 0)
                    <span>{{ $unreadContactCount }} unread</span>
                    @endif
                </div>

                <div class="notification-section">
                    <div class="notification-label">Messages</div>
                    @forelse(($latestUnreadContactMessages ?? collect()) as $message)
                    <a class="notification-item" href="{{ route('admin.contact-messages.show', $message) }}">
                        <span class="notification-title">{{ $message->name }}</span>
                        <span class="notification-text">
                            {{ Str::limit($message->subject ?: $message->message, 54) }}
                        </span>
                        <small>{{ $message->created_at->diffForHumans() }}</small>
                    </a>
                    @empty
                    <div class="notification-empty">No unread messages.</div>
                    @endforelse
                </div>

                <div class="notification-section">
                    <div class="notification-label">Recent Orders</div>
                    @forelse(($latestNotificationOrders ?? collect()) as $order)
                    <a class="notification-item" href="{{ route('admin.orders.show', $order) }}">
                        <span class="notification-title">{{ $order->order_number }}</span>
                        <span class="notification-text">
                            {{ $order->customer_name }} - Rs. {{ number_format($order->total_amount, 2) }}
                        </span>
                        <small>{{ $order->created_at->diffForHumans() }}</small>
                    </a>
                    @empty
                    <div class="notification-empty">No recent orders.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- PROFILE -->
        <div class="topbar-profile">
            <div class="profile-img">A</div>
            <div class="profile-info">
                <span class="name">{{ auth()->user()->name }}</span>
                <small>{{ ucfirst(auth()->user()->role->name) }}</small>
            </div>
            <i class="bi bi-chevron-down"></i>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="topbar-icon" title="Logout">
                <i class="bi bi-power"></i>
            </button>
        </form>

    </div>

</header>
