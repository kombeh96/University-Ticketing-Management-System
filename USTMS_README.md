# University Service & Ticket Management System (USTMS)

An enterprise-level, modular Ticket Management System built with Laravel for managing service requests across multiple university departments.

## Features

- **Modular Architecture**: Clean, feature-based modular structure
- **Role-Based Access Control**: Multiple user roles with granular permissions
- **Ticket Management**: Complete ticket lifecycle with status tracking
- **Department Management**: Organized department structure
- **Communication System**: Thread-based ticket conversations
- **SLA Tracking**: Service Level Agreement monitoring
- **Activity Logging**: Comprehensive audit trail
- **Responsive Dashboard**: Real-time analytics and reporting

## Technology Stack

- **Backend**: Laravel 12.x
- **Frontend**: Blade Templates with Tailwind CSS
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Queue System**: Laravel Queues (Database Driver)
- **Architecture**: Modular + Service Layer + Repository Pattern

## Installation

### Prerequisites

- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm
- Web server (Apache/Nginx)

### Setup Steps

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd ustms
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Database Setup**
   
   Create a MySQL database named `ustms`:
   - Via phpMyAdmin: Create database `ustms` with collation `utf8mb4_unicode_ci`
   - Or via MySQL CLI:
     ```sql
     CREATE DATABASE ustms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ustms
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Run Migrations and Seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Start the Development Server**
   ```bash
   php artisan serve
   ```

   Access the application at `http://localhost:8000`

## Default Users

After running the seeders, you can login with these accounts:

| Role | Email | Password |
|------|-------|----------|
| Administrator | admin@ustms.edu | password |
| Support Officer | john.doe@ustms.edu | password |
| Department Manager | jane.smith@ustms.edu | password |
| Student | student@ustms.edu | password |

## User Roles

### Administrator (admin)
- Full system access
- User management
- Department management
- System configuration

### Department Manager (department_manager)
- Manage department staff
- View department tickets
- Assign tickets to staff
- Generate reports

### Support Officer (support_officer)
- Handle assigned tickets
- Update ticket status
- Communicate with users
- Create internal notes

### Staff (staff)
- Create tickets
- View own tickets
- Update personal information

### Student (student)
- Create tickets
- View own tickets
- Track ticket status

## Module Structure

```
Modules/
├── Auth/
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   ├── Repositories/
│   ├── Requests/
│   ├── Policies/
│   ├── Routes/
│   ├── Views/
│   └── Database/
├── Department/
├── Ticket/
├── Communication/
├── Dashboard/
├── ActivityLog/
└── SLA/
```

## Key Features

### Ticket Management
- Create tickets with categories and priorities
- Automatic department assignment based on category
- Status tracking: Open → Assigned → In Progress → Pending → Resolved → Closed
- File attachments support
- Thread-based conversations

### Department Management
- Department CRUD operations
- Department users assignment
- Ticket routing rules
- Department-specific dashboards

### SLA Management
- Define resolution deadlines
- Track response times
- Automatic escalation for overdue tickets
- Performance metrics

### Activity Logging
- Track all system activities
- IP address and timestamp logging
- User action audit trail
- Searchable activity history

## Development

### Adding New Modules

1. Create module directory structure:
   ```bash
   mkdir -p Modules/ModuleName/{Controllers,Models,Services,Repositories,Requests,Policies,Routes,Views,Database}
   ```

2. Add module to `config/modules.php`

3. Create routes in `Modules/ModuleName/Routes/web.php`

4. Implement models, services, and repositories following the existing patterns

### Coding Standards

- Use Form Request validation
- Implement Repository pattern for data access
- Keep business logic in Services, not Controllers
- Follow RESTful controller design
- Use Dependency Injection
- Apply proper error handling and logging

## Security

- Password hashing with bcrypt
- CSRF protection on all forms
- Input validation and sanitization
- Role-based access control
- SQL injection prevention via Eloquent ORM
- XSS protection

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions, please contact the development team or create an issue in the repository.
