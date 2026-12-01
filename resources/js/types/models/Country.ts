export interface Country {
    id: number;
    code: string;
    name: string;
    iso_code: string;
    phone_code: string;
    phone_regex: string;
    phone_mask: string;
    currency: string;
    active: boolean;
    created_at?: string;
    updated_at?: string;
}
