export interface Article {
  id: string;
  title: string;
  authorName: string;
  authorUniversity: string;
}

export interface Reviewer {
  id: string;
  name: string;
  university: string;
  keywords: string[];
}

export interface Assignment {
  id: string;
  articleId: string;
  reviewerId: string;
  assignedAt: string;
}

export interface ApiListResponse<T> {
  data: T[];
}
