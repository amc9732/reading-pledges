export type Student = {
    id: number;
    name: string;
    grade: string | null;
};

export type StudentWithMinutes = Student & {
    minutes: number;
};
