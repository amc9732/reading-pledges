export type Student = {
    id: number;
    name: string;
    grade: string | null;
};

export type StudentWithTotals = Student & {
    minutes: number;
    owed_cents: number;
};

export type Sponsor = {
    id: number;
    name: string;
    email: string | null;
    phone: string | null;
};

export type SponsorWithTotals = Sponsor & {
    pledges_count: number;
    owed_cents: number;
};

export type Option = {
    id: number;
    name: string;
};

export type Pledge = {
    id: number;
    student_id: number;
    sponsor_id: number;
    cents_per_minute: number;
    max_cents: number | null;
};

export type StudentPledge = Omit<Pledge, 'student_id' | 'sponsor_id'> & {
    sponsor: Option;
    owed_cents: number;
};

export type SponsorPledge = Omit<Pledge, 'student_id' | 'sponsor_id'> & {
    student: Option;
    minutes: number;
    owed_cents: number;
};

export type ReadingLog = {
    id: number;
    read_on: string;
    minutes: number;
    note: string | null;
};

export type EditableReadingLog = ReadingLog & {
    student_id: number;
};
