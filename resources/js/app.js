import Alpine from 'alpinejs';
import {
    createIcons,
    ArrowRight,
    Award,
    Building2,
    Calendar,
    Car,
    Check,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    Clock,
    Compass,
    ExternalLink,
    Eye,
    Fuel,
    Gauge,
    HelpCircle,
    Home,
    Image,
    KeyRound,
    Layers,
    LayoutDashboard,
    Lock,
    LogOut,
    Luggage,
    Mail,
    MapPin,
    Menu,
    MessageCircle,
    MessageSquareQuote,
    Moon,
    Palette,
    Pencil,
    Phone,
    Plus,
    Save,
    Search,
    Settings,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    Star,
    Sun,
    Trash2,
    Type,
    Upload,
    UserCheck,
    Users,
    X,
    ZoomIn,
} from 'lucide';

window.Alpine = Alpine;

window.renderLucideIcons = () => {
    createIcons({
        icons: {
            ArrowRight,
            Award,
            Building2,
            Calendar,
            Car,
            Check,
            CheckCircle2,
            ChevronDown,
            ChevronLeft,
            ChevronRight,
            Clock,
            Compass,
            ExternalLink,
            Eye,
            Fuel,
            Gauge,
            HelpCircle,
            Home,
            Image,
            KeyRound,
            Layers,
            LayoutDashboard,
            Lock,
            LogOut,
            Luggage,
            Mail,
            MapPin,
            Menu,
            MessageCircle,
            MessageSquareQuote,
            Moon,
            Palette,
            Pencil,
            Phone,
            Plus,
            Save,
            Search,
            Settings,
            ShieldCheck,
            SlidersHorizontal,
            Sparkles,
            Star,
            Sun,
            Trash2,
            Type,
            Upload,
            UserCheck,
            Users,
            X,
            ZoomIn,
        },
    });
};

window.rc39Theme = {
    toggle() {
        const root = document.documentElement;
        const isDark = root.classList.toggle('dark');
        localStorage.setItem('rc39-theme', isDark ? 'dark' : 'light');
        window.dispatchEvent(new CustomEvent('rc39-theme-changed', { detail: { dark: isDark } }));
    },
    isDark() {
        return document.documentElement.classList.contains('dark');
    },
};

document.addEventListener('DOMContentLoaded', () => {
    window.renderLucideIcons();

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealEls = document.querySelectorAll('.reveal, .reveal-stagger');

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    const target = entry.target;
                    if (target.classList.contains('reveal-stagger')) {
                        Array.from(target.children).forEach((child, idx) => {
                            const delay = Math.min(idx, 7) * 75;
                            child.style.transitionDelay = `${delay}ms`;
                            setTimeout(() => {
                                child.style.transitionDelay = '';
                            }, 650 + delay);
                        });
                    }

                    target.classList.add('is-visible');
                    observer.unobserve(target);
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -24px 0px' }
        );

        revealEls.forEach((el) => observer.observe(el));
    }

    // Smooth Page Transition on Internal Navigation
    const mainEl = document.getElementById('main-content');
    if (mainEl && !prefersReducedMotion) {
        document.addEventListener('click', (e) => {
            if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            const link = e.target.closest('a[href]');
            if (!link) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

            try {
                const url = new URL(link.href, window.location.origin);
                if (url.origin !== window.location.origin) return;
                if (url.pathname === window.location.pathname && url.search === window.location.search) return;

                e.preventDefault();
                mainEl.classList.add('is-leaving');
                setTimeout(() => {
                    window.location.href = url.href;
                }, 180);
            } catch (_) {}
        });

        window.addEventListener('pageshow', () => {
            mainEl.classList.remove('is-leaving');
        });
    }
});

Alpine.start();
