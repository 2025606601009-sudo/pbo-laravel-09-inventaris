export type Category = {
    id: number;
    name: string;
    description: string | null;
    items_count?: number;
    created_at: string;
    updated_at: string;
};

export type Supplier = {
    id: number;
    name: string;
    contact_person: string | null;
    phone: string | null;
    email: string | null;
    address: string | null;
    items_count?: number;
    created_at: string;
    updated_at: string;
};

export type Location = {
    id: number;
    name: string;
    description: string | null;
    items_count?: number;
    created_at: string;
    updated_at: string;
};

export type Item = {
    id: number;
    code: string;
    name: string;
    category_id: number;
    supplier_id: number;
    location_id: number;
    unit: string;
    stock: number;
    minimum_stock: number;
    description: string | null;
    category?: Category;
    supplier?: Supplier;
    location?: Location;
    created_at: string;
    updated_at: string;
};

export type StockMovement = {
    id: number;
    item_id: number;
    user_id: number;
    type: 'masuk' | 'keluar';
    quantity: number;
    stock_after: number;
    moved_at: string;
    note: string | null;
    item?: Item;
    user?: {
        id: number;
        name: string;
        email: string;
    };
    created_at: string;
    updated_at: string;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    per_page: number;
    links: PaginationLink[];
};

export type DashboardStats = {
    items: number;
    total_stock: number;
    low_stock: number;
    out_of_stock: number;
    categories: number;
    suppliers: number;
    locations: number;
    movements_today: number;
};

export type StockAlertInfo = {
    is_low_stock: boolean;
    is_out_of_stock: boolean;
    minimum_stock: number;
    shortage: number;
};

export type ItemFilters = {
    q?: string | null;
    category?: string | number | null;
    location?: string | number | null;
    status?: string | null;
};

export type MovementFilters = {
    item?: string | number | null;
    type?: string | null;
    date_from?: string | null;
    date_to?: string | null;
};
