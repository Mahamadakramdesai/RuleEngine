**Rule Engine System – Assessment Report**
1. Introduction

This project is a Rule Engine System developed using Core PHP (OOP, PHP 8+) and MySQL. The system is designed to manage rules, organize them into groups, and maintain hierarchical relationships between rules with strict validation constraints.

Each rule can be classified as either a Condition Rule or a Decision Rule, and rules are arranged in a maximum of 3-tier hierarchy inside a group.

The system ensures structured rule execution, data integrity, and validation of business constraints.

2. Objective

The main objective of this system is:

To design and store hierarchical rule structures
To assign rules into groups with parent-child relationships
To enforce rule constraints and tier limitations
To provide a UI for creating, viewing, and editing rule assignments
3. Technologies Used
Core PHP (OOP, PHP 8+)
MySQL
Vue.js (Frontend)
PDO for database connectivity
Custom MVC-like layered architecture
4. System Architecture

The system follows a Layered Architecture pattern:

Frontend (Vue / index.php)
        ↓
Controller Layer
        ↓
Service Layer (Business Logic)
        ↓
Repository Layer (Database Queries)
        ↓
MySQL Database

This ensures separation of concerns and clean code structure.

5. Folder Structure Overview
Backend Structure:
config/Database.php → Database connection setup
controllers/GroupController.php → Handles HTTP requests
core/Container.php → Dependency Injection container
interfaces/RuleAssignmentRepositoryInterface.php → Contract definition
repositories/MysqlRuleAssignmentRepository.php → Database operations
services/RuleAssignmentService.php → Business logic layer
validators/RuleValidator.php → Input and rule validation
bootstrap.php → Application initialization
Frontend:
vue-project/ → UI for managing groups and rule hierarchy
Other Files:
index.php → Entry point
rule_engine.sql → Database schema

6. Database Design
6.1 Rules Table

Stores all rule definitions.

CREATE TABLE rules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  type ENUM('condition', 'decision') NOT NULL
);

6.2 Rule Groups Table

Stores rule grouping information.

CREATE TABLE rule_groups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL
);
6.3 Rule Assignments Table

Stores hierarchical relationship between rules.

CREATE TABLE rule_assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rule_group_id INT NOT NULL,
  rule_id INT NOT NULL,
  parent_id INT NULL,
  tier INT NOT NULL,
  sort_order INT DEFAULT 0,
  FOREIGN KEY (rule_group_id) REFERENCES rule_groups(id),
  FOREIGN KEY (rule_id) REFERENCES rules(id),
  FOREIGN KEY (parent_id) REFERENCES rule_assignments(id)
);

7. Business Rules & Constraints

The system enforces the following rules:

7.1 Tier Limitation
Maximum allowed hierarchy depth is 3 tiers

7.2 Rule Type Constraints
Condition Rule
Can have child rules
Must have at least one child when acting as parent
Decision Rule
Cannot have child rules

7.3 Rule Reuse Constraint
A rule can be reused across different groups
A rule cannot be reused under the same parent node

7.4 Hierarchy Integrity
Parent-child relationships are strictly maintained
Circular dependency is prevented

8. Core Functionalities
8.1 Create Group
Allows creation of new rule groups
Rules can be assigned during creation

8.2 View Group Hierarchy
Displays rules in tree structure format
Maintains order using sort_order
Shows proper tier-based indentation

8.3 Edit Rule Assignments
Modify existing hierarchy
Add/remove rules dynamically
Save updated structure

10. Validation System

Validation is handled in:

RuleValidator.php
RuleAssignmentService.php

Validations include:

Tier limit check (max 3 levels)

Rule type validation

Parent-child rule compatibility

Duplicate rule under same parent prevention

10. Design Patterns Used
Repository Pattern → Database abstraction
Service Layer Pattern → Business logic separation
Interface-based Design → Loose coupling
Dependency Injection (Container.php) → Scalable architecture

12. Key Challenges Solved
Designing hierarchical data structure in relational database
Enforcing multi-level (3-tier) constraints
Managing parent-child rule relationships
Preventing invalid rule assignments
Maintaining ordered rule display

13. Future Enhancements
Drag & drop UI for rule hierarchy
REST API layer
Role-based access control
Audit logs for rule changes
Unit testing using PHPUnit
Performance optimization for large rule sets

14. Conclusion

This Rule Engine System demonstrates a scalable and structured approach to managing hierarchical business rules using Core PHP. The architecture ensures clean separation of concerns, strong validation mechanisms, and flexibility for future enhancements.
