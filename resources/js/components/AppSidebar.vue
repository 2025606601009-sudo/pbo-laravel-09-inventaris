<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ArrowLeftRight,
    ChartColumn,
    LayoutDashboard,
    MapPin,
    Package,
    Tags,
    Truck,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import type { NavItem } from '@/types';

const page = usePage();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutDashboard,
    },
    {
        title: 'Barang',
        href: '/items',
        icon: Package,
    },
    {
        title: 'Transaksi Stok',
        href: '/movements',
        icon: ArrowLeftRight,
    },
    {
        title: 'Laporan',
        href: '/reports/stock',
        icon: ChartColumn,
    },
];

const adminNavItems: NavItem[] = [
    {
        title: 'Kategori',
        href: '/categories',
        icon: Tags,
    },
    {
        title: 'Supplier',
        href: '/suppliers',
        icon: Truck,
    },
    {
        title: 'Lokasi',
        href: '/locations',
        icon: MapPin,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link href="/dashboard">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" label="Inventaris" />
            <NavMain
                v-if="isAdmin"
                :items="adminNavItems"
                label="Data Master"
            />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
