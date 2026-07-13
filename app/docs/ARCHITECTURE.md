# EduCore LMS Architecture

## Overview

EduCore LMS is a commercial School Management System built with Laravel 11 and Filament.

The system is modular.

Every business module is isolated.

Business logic must never be placed inside Filament Resources.

---

## Technology Stack

- Laravel 11
- PHP 8.4
- Filament
- Livewire
- MySQL
- Spatie Permission
- Activity Log

---

## Modules

Core

- Users
- Roles
- Settings

Academic

- Students
- Teachers
- Courses
- Levels
- Groups

Learning

- Attendance
- Homework
- Exams
- Results

Finance

- Payments
- Expenses

System

- Files
- Notifications
- Activity Log

---

## User Architecture

users

↓

student_profiles

teacher_profiles

Future

parent_profiles

employee_profiles

---

## Rules

Users contain only authentication data.

Profiles contain business data.

Soft Deletes must be used.

ULID must be used for business tables.

Enums instead of magic strings.

Policies for authorization.

Services contain business logic.

Filament Resources contain UI only.

No duplicated code.

No inline SQL.

No business logic inside controllers.
