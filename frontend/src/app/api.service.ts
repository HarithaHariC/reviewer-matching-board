import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

import {
  ApiListResponse,
  Article,
  Reviewer,
  Assignment
} from './models';

import { environment } from '../environments/environment';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private baseUrl = environment.apiUrl;

  constructor(private http: HttpClient) {}

  getArticles(): Observable<ApiListResponse<Article>> {
    return this.http.get<ApiListResponse<Article>>(
      this.baseUrl + '/articles'
    );
  }

  getReviewers(): Observable<ApiListResponse<Reviewer>> {
    return this.http.get<ApiListResponse<Reviewer>>(
      this.baseUrl + '/reviewers'
    );
  }

  getAssignments(): Observable<ApiListResponse<Assignment>> {
    return this.http.get<ApiListResponse<Assignment>>(
      this.baseUrl + '/assignments'
    );
  }

  assignReviewer(articleId: string, reviewerId: string): Observable<any> {
    return this.http.post(this.baseUrl + '/assign', {
      articleId: articleId,
      reviewerId: reviewerId
    });
  }
}
