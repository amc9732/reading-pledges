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
};

export type SponsorPledge = Omit<Pledge, 'student_id' | 'sponsor_id'> & {
    student: Option;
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
