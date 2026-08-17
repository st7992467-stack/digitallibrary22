# BICTE Project Module Map

## Proposed title
Digital Library 22

## Objectives
- Digitize library book cataloguing and circulation.
- Provide separate Admin, Librarian and Student dashboards.
- Automate issue, return, reservation, due-date and fine calculation.
- Maintain reports and audit logs.

## Modules
- Authentication and role-based authorization
- Admin: users, books, categories, settings, reports, audit logs
- Librarian: students, books, issue/return, reservations, reports
- Student: search, reserve, loans, history, profile

## Suggested report chapters
1. Introduction
2. Literature Review
3. System Analysis and Design
4. System Development and Implementation
5. Testing and Results
6. Conclusion and Future Scope

## ER entities
Users, Categories, Books, Loans, Reservations, Settings, AuditLogs.

## Important note
This is an academic/local-server implementation. Before production deployment, add HTTPS,
secure environment variables, stronger password policies, file-upload validation if PDFs
are added, email notifications, database backups and server hardening.
