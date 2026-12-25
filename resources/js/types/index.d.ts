import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from '@lucide/vue';

export interface Auth {
    user: User;
    role: string;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
    can?: boolean;
}

export interface NavItemGroup {
    title: string;
    items: NavItem[];
}

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
};

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export interface Quiz {
    id: number;
    title: string;
    description: string | null;
    is_work: boolean;
    timer_count?: number;
    image: string | null;
    created_at?: string;
    fifty_fifty_hint?: boolean;
    can_skip?: boolean;
    for_telegram?: boolean;
    ignore_error?: boolean;
    show_correct_answer?: boolean;
    likes_count?: number;
    questions_count?: number;
    tags?: Tag[];
}

export interface PaginatedResourceResponse<T = unknown> {
    data: T[];
    links: {
        first: string;
        last: string;
        prev: string | null;
        next: string | null;
    };
    meta: {
        current_page: number;
        from: number;
        last_page: number;
        path: string;
        per_page: number;
        to: number;
        total: number;
        links: {
            url: string | null;
            label: string;
            active: boolean;
        }[];
    };
}

export interface PaginatedResponse<T = unknown> {
    data: T[];
    current_page: number;
    first_page_url: string;
    from: number;
    last_page: number;
    last_page_url: string;
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    next_page_url: string | null;
    path: string;
    per_page: number;
    prev_page_url: string | null;
    to: number;
    total: number;
}

export type PaginateData = PaginatedResponse | PaginatedResourceResponse;

export interface Answer {
    id: number | string;
    text: string;
    image: string;
    is_correct: boolean;
    question_id?: number;
    tmdb_image?: string;
}

export interface PostAnswerInfo {
    text: string | null;
    image: string | null;
}

export interface Question {
    id: number;
    question: string | null;
    image: string | null;
    audio: string | null;
    post_answer_info: PostAnswerInfo | null;
    quizzes_ids?: number[];
    quizzes?: Quiz[];
    answers?: Answer[];
    created_at?: string;
    is_ai: boolean;
    is_manual?: boolean;
}

export interface AnswerInGame {
    id: number;
    text: string;
    image: string;
}
export interface Game {
    id: string;
    current_question_id: number;
    correct_count: number;
    quiz: Quiz;
    question?: Question;
    question_row: number[];
    created_at?: string;
    fifty_fifty_hint: boolean;
    can_skip: boolean;
    time_taken?: string;
}

export interface aiQuestionText {
    text: string;
    description: string;
    answers: {
        answer: string;
        is_correct: boolean;
    }[];
}

export interface Article {
    id: number;
    title: string;
    slug: string;
    content: string;
    image: string;
    created_at: string;
}

export interface Tag {
    id: number;
    name: string;
    slug: string;
    type: string | null;
    order_column: number | null;
    created_at: string;
    quizzes_count?: number;
}

export interface LogChanges {
    id?: number;
    attributes: Record<string, unknown>;
    old: Record<string, unknown>;
}

export interface Log {
    id: number;
    user: User;
    description: string;
    changes: LogChanges;
    properties: {
        quizzes?: {
            attached: Quiz[];
            detached: Quiz[];
        };
        answers?: {
            attached: Answer[];
            detached: Answer[];
            updated: LogChanges[];
        };
        tags?: {
            attached: { name: string }[];
            detached: { name: string }[];
        };
    };
    created_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;
