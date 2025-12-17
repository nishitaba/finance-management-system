# VaultFlow - Introduction

## Overview

**VaultFlow** is a modern, secure internal banking prototype designed to demonstrate core financial application principles in a controlled, educational environment. Built with **PHP**, **MySQL**, and **Bootstrap 5**, VaultFlow provides a complete user and administrative interface for managing bank accounts, processing transactions, and maintaining secure financial records.

VaultFlow is **not intended for production use with real money** without substantial security hardening and regulatory compliance work. Instead, it serves as a learning platform and architectural reference for building financial applications.

## Purpose

The project was created to:

- **Demonstrate secure banking workflows**: user registration, authentication, account management, and transaction processing.
- **Showcase modern web development practices**: clean separation of concerns, centralized theming, responsive UI design, and prepared-statement database access.
- **Provide an educational reference**: for developers learning financial application architecture, security best practices, and admin panel design.
- **Establish a foundation for future development**: modular code structure, CSS variable system, and extensible admin controls enable rapid feature addition.

## Project Scope

### In Scope

- User account creation and secure authentication (registration, login, logout).
- Account dashboard with balance display and transaction history.
- Core financial operations: deposits, withdrawals, and peer-to-peer transfers.
- Admin panel for user management, account oversight, and operational controls.
- User-friendly interface with dark-emerald theme and responsive layouts.
- Database-driven architecture with prepared statements and transactional integrity.

### Out of Scope (For Production Use)

- Real payment processing or integration with banking APIs.
- PCI-DSS compliance or payment card handling.
- GDPR, regulatory, or financial-licensing requirements.
- Multi-tenant or multi-currency support (architecture supports future extension).
- High-availability clustering or horizontal scaling.

## Technology Stack

| Layer                    | Technology                                               |
| ------------------------ | -------------------------------------------------------- |
| **Frontend**             | HTML5, CSS3 (custom theme + Bootstrap 5.3.2), JavaScript |
| **Backend**              | PHP 7.4+ / PHP 8.x                                       |
| **Database**             | MySQL 5.7+ / MariaDB 10.3+                               |
| **UI Framework**         | Bootstrap 5.3.2 (CDN)                                    |
| **Icons**                | FontAwesome 6.4.0 (CDN)                                  |
| **Styling Architecture** | Shared theme CSS + targeted Bootstrap overrides          |

## Key Features

### User Workflows

- **Secure Registration**: Server-side validation, password hashing, and email-like user identification.
- **Dashboard**: Real-time balance, recent transactions, and quick-action buttons for common operations.
- **Deposits & Withdrawals**: Simple forms with validation and confirmation.
- **Transfers**: Peer-to-peer fund transfers with atomic database transactions ensuring consistency.
- **Transaction History**: Filterable, detailed record of all account activity.

### Admin Panel

- **User Management**: View all users, edit profiles, and delete accounts (with confirmation modal).
- **Account Oversight**: Monitor account balances and transaction volumes.
- **Admin Authentication**: Separate secure login for administrative staff.
- **Operational Controls**: Quick stats, user actions, and audit-ready logs.

### Design & UX

- **Dark-Emerald Theme**: Professional, modern aesthetic with centralized CSS variables for consistency.
- **Responsive Layout**: Mobile-first design using Bootstrap grid system; works on desktop, tablet, and smartphone.
- **Polished Components**: Themed buttons, cards, forms, and modals with hover effects and smooth transitions.
- **Accessibility Foundation**: Semantic HTML, ARIA attributes, and keyboard-navigable forms (further hardening recommended).

## Project Structure

```
banking/
├── config.php                 # Database and app configuration
├── lib.php                    # Shared utility functions
├── index.php                  # Homepage / hero landing
├── register.php               # User registration form
├── login.php                  # User login form
├── logout.php                 # Session termination
├── dashboard.php              # User account dashboard
├── deposit.php                # Deposit form and handler
├── withdraw.php               # Withdrawal form and handler
├── transfer.php               # Transfer form and handler
├── transactions.php           # Transaction history view
├── admin/
│   ├── login_admin.php        # Admin login form
│   ├── index.php              # Admin directory redirect
│   ├── dashboard.php          # Admin dashboard with stats
│   ├── users.php              # User management interface
│   └── admin_info.php         # Admin information page
├── assets/
│   └── css/
│       ├── style.css          # Main theme and component styles
│       └── overrides.css      # Bootstrap utility overrides
├── docs/
│   ├── usecase.puml           # PlantUML use-case diagram source
│   ├── INTRODUCTION.md        # This file
│   ├── CONCLUSION.md          # Project summary and status
│   └── KEY_FEATURES.md        # Detailed feature list
├── migrations/
│   └── 20251128_update_currency.sql  # Currency initialization migration
└── db.sql                     # Database schema and initialization

```

## Quick Start

### Prerequisites

- **XAMPP** (or local PHP 7.4+/MySQL server)
- **Web browser** (Chrome, Firefox, Safari, Edge)

### Installation Steps

1. **Clone or extract** the project to your XAMPP `htdocs` folder:

   ```
   C:\xampp\htdocs\banking
   ```

2. **Create the database** and import the schema:

   ```bash
   mysql -u root -p < db.sql
   ```

   This creates the `vaultflow` database with tables for `users` and `accounts`.

3. **Configure database connection** (if needed):

   - Open `config.php` and verify `$db_host`, `$db_user`, `$db_password`, and `$db_name`.

4. **Start XAMPP services**:

   - Start Apache and MySQL from the XAMPP Control Panel.

5. **Open in browser**:

   ```
   http://localhost/banking/
   ```

6. **Test the application**:
   - **Register** a new user account.
   - **Login** and view your dashboard.
   - **Deposit** or **transfer** funds to test transactions.
   - **Admin login** (if applicable) at `http://localhost/banking/admin/`.

## Security Posture

VaultFlow implements foundational security practices suitable for a learning environment. **Production deployment requires substantial additional hardening**:

### Currently Implemented

- Password hashing using PHP's `password_hash()` and `password_verify()`.
- Prepared statements (PDO) to prevent SQL injection.
- CSRF token scaffolding for form protection.
- Session-based user authentication.
- Admin access restrictions on sensitive pages.

### Recommended Production Additions

- HTTPS with valid SSL/TLS certificates.
- Rate limiting on login and sensitive endpoints.
- 2FA (TOTP or email verification).
- Account lockout after failed login attempts.
- Input sanitization and output escaping.
- Structured audit logging.
- Web Application Firewall (WAF) or reverse proxy.
- Regular security audits and penetration testing.

For detailed security considerations, see `docs/SECURITY.md` (if available).

## Development Notes

### CSS Architecture

- **`assets/css/style.css`**: Main theme file with `:root` variables (colors, spacing) and component styles (buttons, cards, forms, auth boxes).
- **`assets/css/overrides.css`**: Bootstrap utility overrides using `!important` to ensure dark theme displays consistently.
- Centralized CSS variables allow theme changes to propagate across the entire site.

### Database Design

- **`users` table**: Stores user credentials, contact info, and account status.
- **`accounts` table**: Holds account balances, currency, and links to users.
- **`transactions` table**: Records all deposits, withdrawals, and transfers with audit data.

### Planned Enhancements

- Migration tooling (Phinx or Flyway) for schema version control.
- Unit and integration tests (PHPUnit).
- CI/CD pipeline (GitHub Actions).
- Monitoring and logging infrastructure.
- Multi-language support (i18n).
- Advanced admin features (role-based access control, audit trail).

## Limitations

VaultFlow is a **prototype** with inherent limitations:

- **Single-instance database**: No replication or high availability.
- **No audit logging**: Admin actions are not permanently recorded.
- **Basic validation**: Input sanitization and error handling are incomplete.
- **Development-focused**: Designed for XAMPP; production requires hardening.
- **Single-language**: All content is in English.

For a complete list of limitations and recommended mitigations, refer to `docs/LIMITATIONS.md`.

## Contributing & Future Work

VaultFlow is open for extension. Common next steps include:

- Add role-based access control (RBAC) to the admin panel.
- Implement 2FA for user and admin accounts.
- Build an API layer for third-party integrations.
- Create automated test suites.
- Deploy to a staging environment with monitoring.
- Integrate real payment processing (if applicable).

## License & Disclaimer

**For educational and prototyping purposes only.** This project is provided as-is without warranty. Do not use with real financial data or money without:

- Professional security audit.
- Legal and regulatory review.
- Appropriate insurance and compliance certifications.

## Support & Questions

Refer to the documentation in the `docs/` folder for:

- Module design and architecture: `docs/MODULE_DESIGN.md`
- Security considerations: `docs/SECURITY.md`
- Project limitations: `docs/LIMITATIONS.md`
- Key features and conclusion: `docs/KEY_FEATURES.md` and `docs/CONCLUSION.md`

For questions or issues, review the code comments, consult the use-case diagram (`docs/usecase.puml`), or refer to the module design document.

---

**Last Updated**: December 2025  
**Project**: VaultFlow v1.0 (Prototype)  
**Status**: Development / Educational Use
