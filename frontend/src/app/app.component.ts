import { Component, OnInit, OnDestroy } from '@angular/core';
import { HttpErrorResponse } from '@angular/common/http';
import { forkJoin } from 'rxjs';

import { ApiService } from './api.service';
import { Article, Reviewer, Assignment } from './models';

@Component({
  selector: 'app-root',
  templateUrl: './app.component.html',
  styleUrls: ['./app.component.css']
})
export class AppComponent implements OnInit, OnDestroy {
  articles: Article[] = [];
  reviewers: Reviewer[] = [];
  assignments: Assignment[] = [];

  selectedArticle: Article = null;

  loading = true;
  assigning = false;
  assigningReviewerId: string = null;

  message = '';
  messageType: 'success' | 'error' = 'success';

  private messageTimer: any;

  constructor(private apiService: ApiService) {}

  ngOnInit(): void {
    forkJoin([
      this.apiService.getArticles(),
      this.apiService.getReviewers(),
      this.apiService.getAssignments()
    ]).subscribe(
      (results: any[]) => {
        this.articles = results[0].data || [];
        this.reviewers = results[1].data || [];
        this.assignments = results[2].data || [];

        this.selectedArticle = this.articles.length
          ? this.articles[0]
          : null;

        this.loading = false;
      },
      () => {
        this.loading = false;

        this.showMessage(
          'Unable to load data. Please check that the Laravel API is running.',
          'error'
        );
      }
    );
  }

  selectArticle(article: Article): void {
    this.selectedArticle = article;
    this.clearMessage();
  }

  isConflict(reviewer: Reviewer): boolean {
    if (!this.selectedArticle) {
      return false;
    }

    const authorUniversity = this.normalise(
      this.selectedArticle.authorUniversity
    );

    const reviewerUniversity = this.normalise(
      reviewer.university
    );

    return authorUniversity !== '' &&
      authorUniversity === reviewerUniversity;
  }

  getCurrentAssignment(): Assignment {
    if (!this.selectedArticle) {
      return null;
    }

    return this.assignments.find(
      assignment => assignment.articleId === this.selectedArticle.id
    ) || null;
  }

  getCurrentAssignedReviewer(): Reviewer {
    const assignment = this.getCurrentAssignment();

    if (!assignment) {
      return null;
    }

    return this.reviewers.find(
      reviewer => reviewer.id === assignment.reviewerId
    ) || null;
  }

  isAssignedToReviewer(reviewer: Reviewer): boolean {
    const assignment = this.getCurrentAssignment();

    return !!assignment && assignment.reviewerId === reviewer.id;
  }

  assignReviewer(reviewer: Reviewer): void {
    if (
      !this.selectedArticle ||
      this.assigning ||
      this.isConflict(reviewer) ||
      this.isAssignedToReviewer(reviewer)
    ) {
      return;
    }

    this.assigning = true;
    this.assigningReviewerId = reviewer.id;
    this.clearMessage();

    this.apiService.assignReviewer(
      this.selectedArticle.id,
      reviewer.id
    ).subscribe(
      (response: any) => {
        const updatedAssignment: Assignment = response.data;

        const existingIndex = this.assignments.findIndex(
          assignment => assignment.articleId === updatedAssignment.articleId
        );

        if (existingIndex !== -1) {
          // Update the existing assignment in the frontend.
          this.assignments[existingIndex] = updatedAssignment;
        } else {
          // Add a new assignment.
          this.assignments.push(updatedAssignment);
        }

        this.showMessage(
          response.message || 'Reviewer assigned successfully.',
          'success'
        );

        this.assigning = false;
        this.assigningReviewerId = null;
      },
      (error: HttpErrorResponse) => {
        const errorMessage = error.error && error.error.message
          ? error.error.message
          : 'Assignment failed. Please try again.';

        this.showMessage(errorMessage, 'error');

        this.assigning = false;
        this.assigningReviewerId = null;
      }
    );
  }

  private normalise(value: string): string {
    return (value || '').trim().toLowerCase();
  }

  private showMessage(
    message: string,
    type: 'success' | 'error'
  ): void {
    this.clearMessage();

    this.message = message;
    this.messageType = type;

    // Automatically hide the message after 4 seconds.
    this.messageTimer = setTimeout(() => {
      this.message = '';
    }, 4000);
  }

  private clearMessage(): void {
    if (this.messageTimer) {
      clearTimeout(this.messageTimer);
      this.messageTimer = null;
    }

    this.message = '';
  }

  ngOnDestroy(): void {
    if (this.messageTimer) {
        clearTimeout(this.messageTimer);
      }
    }
    isArticleAssigned(article: Article): boolean {
    return this.assignments.some(
      assignment => assignment.articleId === article.id
    );
  }
}
