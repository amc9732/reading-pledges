export type Student = {
    id: number;
    name: string;
    grade: string | null;
};

export type StudentWithMinutes = Student & {
    minutes: number;
};

export type Sponsor = {
    id: number;
    name: string;
    email: string | null;
    phone: string | null;
};

export type SponsorWithPledgeCount = Sponsor & {
    pledges_count: number;
};
