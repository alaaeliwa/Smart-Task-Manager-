<div class="relative" x-data="notificationsComponent()" x-init="initNotifications()">
    <button @click="toggleDropdown()" class="relative p-2 text-gray-400 hover:text-indigo-600 transition-colors rounded-full hover:bg-indigo-50 ml-2 focus:outline-none focus:ring-2 focus:ring-indigo-200">
        <span class="material-symbols-outlined text-[22px]">notifications</span>
        
        <span x-show="unreadCount > 0" x-cloak class="absolute top-1.5 right-1.5 min-w-[14px] h-[14px] bg-red-500 rounded-full border-2 border-white flex items-center justify-center">
            <span class="text-[8px] font-bold text-white px-1" x-text="unreadCount > 9 ? '9+' : unreadCount"></span>
        </span>
    </button>

    <!-- Dropdown -->
    <div x-show="isOpen" @click.away="isOpen = false" x-transition.opacity.duration.200ms x-cloak
         class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.15)] border border-gray-100 overflow-hidden z-50">
        
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-50 bg-gray-50/50">
            <h3 class="font-bold text-gray-800 text-[13px]">Notifications</h3>
            <button x-show="unreadCount > 0" @click="markAllAsRead()" class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                Mark all as read
            </button>
        </div>

        <div class="max-h-[350px] overflow-y-auto">
            <template x-if="loading">
                <div class="p-6 flex flex-col items-center justify-center">
                    <span class="material-symbols-outlined animate-spin text-gray-300 text-[24px]">sync</span>
                </div>
            </template>
            
            <template x-if="!loading && notifications.length === 0">
                <div class="p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                        <span class="material-symbols-outlined text-gray-400 text-[24px]">notifications_paused</span>
                    </div>
                    <p class="text-[13px] font-semibold text-gray-700">No notifications yet</p>
                    <p class="text-[11px] text-gray-400 mt-1">When you get notifications, they'll show up here.</p>
                </div>
            </template>

            <template x-for="notif in notifications" :key="notif.id">
                <div @click="handleNotificationClick(notif)" 
                     :class="{'bg-indigo-50/30': notif.read_at === null, 'hover:bg-gray-50': true}"
                     class="px-4 py-3 border-b border-gray-50 cursor-pointer transition-colors flex gap-3 relative">
                     
                    <div class="min-w-[32px] h-[32px] rounded-full flex items-center justify-center"
                         :class="notif.data.color ? `bg-${notif.data.color}-100 text-${notif.data.color}-600` : 'bg-gray-100 text-gray-600'">
                        <span class="material-symbols-outlined text-[16px]" x-text="notif.data.icon || 'notifications'"></span>
                    </div>
                    
                    <div class="flex-1">
                        <p class="text-[13px] font-semibold text-gray-800 leading-tight mb-0.5" x-text="notif.data.title"></p>
                        <p class="text-[11px] text-gray-500 leading-snug" x-text="notif.data.message"></p>
                        <p class="text-[9px] font-bold text-gray-400 mt-1.5 uppercase tracking-wider" x-text="formatDate(notif.created_at)"></p>
                    </div>

                    <div x-show="notif.read_at === null" class="w-2 h-2 rounded-full bg-indigo-500 mt-1.5"></div>
                </div>
            </template>
        </div>
        
        <div class="p-2 border-t border-gray-50 bg-gray-50/30 text-center">
            <a href="#" class="text-[11px] font-bold text-gray-500 hover:text-gray-800">View All</a>
        </div>
    </div>
</div>

<script>
function notificationsComponent() {
    return {
        isOpen: false,
        loading: false,
        notifications: [],
        unreadCount: 0,
        
        initNotifications() {
            this.fetchNotifications();
            // Polling every minute
            setInterval(() => {
                this.fetchNotifications();
            }, 60000);
        },
        
        toggleDropdown() {
            this.isOpen = !this.isOpen;
            if (this.isOpen && this.notifications.length === 0) {
                this.fetchNotifications();
            }
        },
        
        async fetchNotifications() {
            try {
                this.loading = true;
                const response = await fetch('/dashboard/notifications');
                const data = await response.json();
                this.notifications = data.notifications;
                this.unreadCount = data.unread_count;
            } catch (error) {
                console.error("Error fetching notifications", error);
            } finally {
                this.loading = false;
            }
        },
        
        async markAllAsRead() {
            try {
                await fetch('/dashboard/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });
                this.unreadCount = 0;
                this.notifications = this.notifications.map(n => ({...n, read_at: new Date().toISOString()}));
            } catch (error) {
                console.error("Error marking all as read", error);
            }
        },
        
        async handleNotificationClick(notif) {
            if (notif.read_at === null) {
                try {
                    await fetch(`/dashboard/notifications/${notif.id}/mark-read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    this.unreadCount = Math.max(0, this.unreadCount - 1);
                    notif.read_at = new Date().toISOString();
                } catch (error) {
                    console.error("Error marking as read", error);
                }
            }
            if (notif.data.url) {
                window.location.href = notif.data.url;
            }
        },
        
        formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            
            if (diffMins < 1) return 'Just now';
            if (diffMins < 60) return `${diffMins} min ago`;
            const diffHours = Math.floor(diffMins / 60);
            if (diffHours < 24) return `${diffHours} hrs ago`;
            return date.toLocaleDateString();
        }
    }
}
</script>
