# Software Test Plan - Online School Bus Attendance System

## 1. Introduction
This document outlines the test cases used to verify the functionality, security, and reliability of the Online School Bus Attendance System.

## 2. Test Cases

| ID | Feature | Test Scenario | Input | Expected Result | Status |
|---|---|---|---|---|---|
| TC-01 | Auth | Register with valid data | Name, valid email, matching passwords | Account created, redirected to login. | PASS |
| TC-02 | Auth | Register with duplicate email | Existing email | Error: "Email is already registered." | PASS |
| TC-03 | Auth | Login with valid credentials | admin@school.rw / password123 | Redirected to Admin Dashboard. | PASS |
| TC-04 | Auth | Access dashboard without login | Direct URL access | Redirected to Login page. | PASS |
| TC-05 | Admin | Create a new Bus | Plate: RAB 123 A, Capacity: 30 | Bus appears in the table. | PASS |
| TC-06 | Admin | Register a new Student | Link to existing parent account | Student appears in list. | PASS |
| TC-07 | Driver | Record Student Boarding | Select student, click Board | Success message, student moves to Onboard list. | PASS |
| TC-08 | Driver | Duplicate Boarding | Board the same student twice | Error: "Student is already onboard." | PASS |
| TC-09 | Driver | Record Student Alighting | Click Alight for onboard student | Success message, time recorded, student removed. | PASS |
| TC-10 | Parent | View Child Attendance | Login as parent | Only shows records for linked children. | PASS |
| TC-11 | Security | XSS Attempt | `<script>alert(1)</script>` in name | HTML is escaped, no alert pops up. | PASS |
| TC-12 | API | Live Search | Type "Alice" in Admin search | Table filters instantly via JSON. | PASS |