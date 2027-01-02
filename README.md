# BidHub API

BidHub is an online auction platform developed as a Laravel graduation project. It provides a RESTful API that allows sellers to publish products and create auctions while buyers can participate in auctions, place bids and complete purchases through a digital wallet system.

## Project Status

**Currently in Development — Sprint 2**

The initial project structure, database design, models and relationships have been established. Functional modules are being implemented incrementally following the Agile methodology.

## Main Features

- User registration and authentication
- Email verification
- Role-based access control
- Seller identity verification
- Product and category management
- Multiple auction types
- Manual and automatic bidding
- Real-time bid concurrency handling
- Digital wallet management
- Auction deposit management
- Invoice generation and payments
- Alternative winner offers
- Auction watchlist
- Seller ratings and reviews
- Notifications
- Reporting and moderation
- Administration and platform settings

## Technologies

| Technology | Purpose |
|------------|---------|
| PHP | Backend development |
| Laravel | Backend framework |
| MySQL 8 | Relational database |
| Laravel Sanctum | API authentication |
| Laravel Modules | Modular architecture |
| Redis | Caching and queues |
| Laravel Horizon | Queue monitoring |
| Laravel Scheduler | Scheduled operations |
| PHPUnit / Pest | Automated testing |
| Postman | API testing |
| Git & GitHub | Version control and collaboration |

Some technologies and features are planned for upcoming sprints.

## System Actors

| Role | Responsibilities |
|------|------------------|
| Guest | Browse, search and view public auctions |
| Buyer | Participate in auctions, manage wallet and complete purchases |
| Seller | Manage products and auctions after identity verification |
| Moderator | Review verification requests, reports and violations |
| Admin | Manage users, categories, settings and platform operations |

## Architecture

BidHub follows a Modular Monolithic Architecture.

The application is divided into independent business modules within a single Laravel application.

This architecture was selected to:

- Improve separation of concerns.
- Simplify maintenance and testing.
- Support parallel development among team members.
- Reduce unnecessary dependencies between modules.
- Maintain consistency across financial and bidding operations.

### Design Patterns and Principles

- Service Layer
- Repository Pattern
- Dependency Injection
- Strategy Pattern
- Event-Driven Communication
- SOLID Principles

### Request Lifecycle

1. Form Requests validate incoming data.
2. Policies verify user authorization.
3. Controllers receive requests and delegate operations.
4. Services handle business logic.
5. Repositories handle database operations.
6. API Resources format JSON responses.

Modules communicate through defined Contracts, Services and Events.

## Project Structure

```text
bidhub-api/
├── Modules/
│   ├── Auctions/
│   ├── Bidding/
│   ├── Catalog/
│   ├── Moderation/
│   ├── Notifications/
│   ├── Payments/
│   ├── Ratings/
│   ├── SellerVerification/
│   ├── Users/
│   ├── Wallet/
│   ├── Watchlist/
│   └── WinnerOffer/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
└── README.md
```

## Modules

| Module | Responsibility |
|--------|----------------|
| Users | Authentication, user profiles, roles and permissions |
| SellerVerification | Seller identity verification and approval |
| Catalog | Products, categories, attributes and media |
| Auctions | Auction creation, scheduling and lifecycle management |
| Bidding | Manual bidding, proxy bidding and concurrency handling |
| Wallet | Balances, deposits and financial transactions |
| Payments | Invoices, payments and platform commissions |
| WinnerOffer | Alternative winner offers and responses |
| Watchlist | Following and managing favorite auctions |
| Ratings | Seller ratings and reviews |
| Moderation | Reports, violations and administrative actions |
| Notifications | User notifications and event-based alerts |

## Auction Types

### English Auction

An ascending-price auction where participants place increasingly higher bids while respecting the minimum bid increment.

### Dutch Auction

A descending-price auction where the price decreases periodically until a buyer accepts the current price or the auction expires.

### Sealed Bid Auction

Participants submit confidential bids that remain hidden until the auction closes.

### Buy Now

Eligible auctions allow buyers to purchase a product immediately at a predefined price.

## Auction Lifecycle

The system supports the following auction states:

- Draft
- Scheduled
- Active
- Ended
- Paid
- Cancelled
- Failed

State transitions are controlled by business rules and scheduled operations.

## Business Flow

1. A user registers and verifies their email.
2. A digital wallet is created for the user.
3. Users who want to sell products submit a seller verification request.
4. A moderator reviews the verification request.
5. An approved seller creates a product and schedules an auction.
6. Buyers reserve the required deposit before participating.
7. Eligible buyers submit bids according to auction rules.
8. The system closes the auction and determines the eligible winner.
9. An invoice is generated for the winner.
10. Deposits are released for unsuccessful participants.
11. The winner completes payment within the allowed period.
12. If the winner fails to pay, the alternative winner process is initiated.
13. After delivery and receipt confirmation, the seller receives the payment after commission deduction.
14. The buyer can rate the seller after completing the transaction.

## Financial and Business Rules

- Each user has a single digital wallet.
- Available and reserved balances are managed separately.
- A participation deposit is reserved once per buyer per auction.
- Sellers cannot bid on their own auctions.
- Minimum bid increments are enforced.
- Concurrent bids are handled using database transactions and locking.
- Financial transactions are recorded for auditing.
- Monetary values use fixed-precision decimal types.
- Auction timestamps are handled in UTC.
- Sensitive business operations are protected through authorization policies.

## Installation

### Requirements

- PHP compatible with composer.json
- Composer
- MySQL 8
- Redis
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/ayadd22/bidhub-api.git
cd bidhub-api
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

For Linux, macOS or Git Bash:

```bash
cp .env.example .env
```

For Windows Command Prompt:

```cmd
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure Database

Create a local database named `bidhub` and update the database credentials in the `.env` file.

```env
APP_NAME=BidHub
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bidhub
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Never commit the `.env` file or sensitive credentials.

### 5. Run Migrations

```bash
php artisan migrate
```

Run database seeders once available:

```bash
php artisan db:seed
```

### 6. Start the Development Server

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

### 7. Check Available Routes

```bash
php artisan route:list --path=api
```

## Background Services

Once Redis, Horizon and scheduled operations are configured, run the following commands in separate terminals.

### Queue Processing

```bash
php artisan horizon
```

### Task Scheduling

```bash
php artisan schedule:work
```

### Scheduled Tasks List

```bash
php artisan schedule:list
```

## API Information

### API Base URL

```text
http://127.0.0.1:8000/api/v1
```

### Authentication

Protected endpoints use Laravel Sanctum with Bearer Tokens.

```http
Authorization: Bearer {access_token}
Accept: application/json
Content-Type: application/json
```

### API Versioning

The API follows a versioned structure to support future changes and maintain backward compatibility.

## Testing

Configure a separate testing database before running automated tests.

```bash
php artisan test
```

Testing will cover:

- Authentication and authorization
- Input validation
- Seller verification
- Product management
- Auction lifecycle
- Bidding business rules
- Concurrent bidding
- Wallet transactions
- Deposit reservations and refunds
- Invoice payments
- Alternative winner offers
- Integration between modules

## Development Workflow

The team follows Agile methodology with weekly sprints.

### Branching Strategy

The `main` branch represents the shared stable version of the project.

Each developer creates a separate feature branch for their assigned task.

```bash
git switch main
git pull --ff-only origin main
git switch -c feature/task-name
```

### Branch Naming Convention

```text
feature/user-registration
feature/media-service
feature/wallet-setup
feature/auction-setup
fix/validation-error
```

### Commit Convention

```text
feat: add user registration
fix: resolve wallet balance validation
refactor: improve auction service
test: add bidding feature tests
docs: update API documentation
```

### Pull Request Rules

- Direct pushes to main are not allowed.
- Each task must be developed on a separate branch.
- Developers must test their changes before submitting a Pull Request.
- Every Pull Request must include a summary of changes.
- Code review is required before merging.
- Review comments must be resolved before approval.
- Developers must synchronize their branches after merging changes.

## Sprint Plan

| Sprint | Scope |
|--------|-------|
| Sprint 1 | Requirements analysis, Use Cases, ERD, Normalization, API design, architecture and project setup |
| Sprint 2 | Authentication, seller verification, products, categories, wallets, ascending auctions, search and manual bidding |
| Sprint 3 | Advanced bidding, auction automation, payments, invoices, alternative winner offers and notifications |
| Sprint 4 | Administration, reporting, security improvements, testing, documentation and final delivery |

## Development Team

| Team Member | Role |
|-------------|------|
| Nour | Team Leader |
| Aya | Deputy Team Leader |
| Sara | Backend Developer |
| Asmaa | Backend Developer |

## Project Documentation

The project analysis and design documentation includes:

- Functional Requirements
- Non-Functional Requirements
- Use Cases
- Entity Relationship Diagram (ERD)
- Database Normalization
- Auction State Diagram
- API Endpoints
- Modules and Responsibilities
- Sprint Planning

## Project Information

This project is developed as part of the Advanced Laravel Backend Development Graduation Project.

The application is currently under active development.
