const dollars = new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
});

/** 1250 → "$12.50" */
export function formatCents(cents: number): string {
    return dollars.format(cents / 100);
}

/** 5 → "5¢/min" */
export function formatRate(centsPerMinute: number): string {
    return `${centsPerMinute}¢/min`;
}

/** "12.50" → 1250; blank or invalid → null */
export function dollarsToCents(value: unknown): number | null {
    if (typeof value !== 'string' && typeof value !== 'number') {
        return null;
    }

    const text = String(value).replace(/[$,\s]/g, '');

    if (text === '') {
        return null;
    }

    const amount = Number(text);

    return Number.isFinite(amount) ? Math.round(amount * 100) : null;
}

/** 1250 → "12.50"; null → "" (for prefilling dollar inputs) */
export function centsToDollarInput(cents: number | null): string {
    return cents === null ? '' : (cents / 100).toFixed(2);
}
