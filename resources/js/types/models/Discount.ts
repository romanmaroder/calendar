export interface Discount {
    id: number;
    name: string;
    type: 'percent' | 'fixed';
    value: number;
    service_id: number | null;
    group_id: number | null;
    user_id: number | null;
    starts_at: string | null;
    ends_at: string | null;
    min_price: number | null;
    max_discount_amount: number | null;
    is_stackable: boolean;
    is_active: boolean;
    created_at: string | null;
    updated_at: string | null;
}

export interface DiscountDetail {
    id: number;
    name: string;
    type: 'percent' | 'fixed';
    value: number;
    calculated_amount: number;
    is_stackable: boolean;
}

export interface PriceCalculationResult {
    base_price: number;
    master_price: number;
    discount_amount: number;
    final_price: number;
    price_type: 'base' | 'fixed' | 'percent' | 'amount';
    discounts_details: DiscountDetail[];
}

export interface DiscountFormData {
    name: string;
    type: 'percent' | 'fixed';
    value: number;
    service_id: number | null;
    group_id: number | null;
    user_id: number | null;
    starts_at: string | null;
    ends_at: string | null;
    min_price: number | null;
    max_discount_amount: number | null;
    is_stackable: boolean;
    is_active: boolean;
}
