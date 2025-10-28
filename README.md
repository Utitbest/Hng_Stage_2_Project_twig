# Ticket System - PHP/Twig Application

A ticket management system built with plain PHP, Twig templating engine, and Supabase backend.

## Project Structure

```
project/
├── public/              # Web root
│   ├── index.php       # Application entry point
│   ├── .htaccess       # URL rewriting rules
│   ├── css/            # Stylesheets
│   │   └── style.css
│   └── js/             # Client-side JavaScript
│       ├── app.js
│       ├── auth.js
│       ├── dashboard.js
│       ├── tickets.js
│       ├── ticket-form.js
│       ├── ticket-details.js
│       └── ticket-edit.js
├── src/                # PHP classes
│   ├── config.php      # Configuration
│   ├── Router.php      # Routing system
│   ├── SupabaseClient.php  # Supabase API client
│   ├── AuthController.php  # Authentication logic
│   └── TicketController.php # Ticket CRUD operations
├── templates/          # Twig templates
│   ├── base.twig       # Base layout
│   ├── landing.twig    # Landing page
│   ├── dashboard.twig  # Dashboard
│   ├── auth/           # Authentication pages
│   │   ├── login.twig
│   │   └── signup.twig
│   ├── tickets/        # Ticket management pages
│   │   ├── tickets.twig
│   │   ├── create.twig
│   │   ├── details.twig
│   │   └── edit.twig
│   └── components/     # Reusable components
│       ├── navbar.twig
│       └── footer.twig
├── .env                # Environment variables
├── .htaccess           # Root rewrite rules
└── composer.json       # PHP dependencies

```

## Features

- User authentication with Supabase (signup/login/logout)
- Create, read, update, and delete tickets
- Filter tickets by status and priority
- Responsive design
- Client-side interactivity with vanilla JavaScript
- Server-side rendering with Twig templates
- RESTful API endpoints
- Row Level Security (RLS) with Supabase

## Requirements

- PHP 8.0 or higher
- Composer
- Apache web server with mod_rewrite enabled
- Supabase account with configured project

## Setup Instructions

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Configure Environment Variables**

   Update the `.env` file with your Supabase credentials:
   ```
   VITE_SUPABASE_URL=your_supabase_url
   VITE_SUPABASE_ANON_KEY=your_supabase_anon_key
   ```

3. **Database Setup**

   The database migration has already been applied, creating the `tickets` table with:
   - UUID primary key
   - Title, description, status, priority fields
   - User relationship
   - Row Level Security policies
   - Automatic timestamps

4. **Web Server Configuration**

   For Apache, ensure:
   - `mod_rewrite` is enabled
   - `.htaccess` files are allowed
   - Document root points to the `public/` directory

   Example Apache virtual host:
   ```apache
   <VirtualHost *:80>
       ServerName localhost
       DocumentRoot /path/to/project/public

       <Directory /path/to/project/public>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

5. **Start the Application**

   Access the application through your web server (e.g., `http://localhost`)

## Architecture

### Backend (PHP)

- **Router**: Custom routing system supporting GET, POST, PUT, DELETE methods
- **Controllers**: Separate controllers for authentication and ticket management
- **Supabase Client**: Wrapper for Supabase REST API and Auth endpoints
- **Session Management**: PHP sessions for user authentication state

### Frontend (Twig + JavaScript)

- **Twig Templates**: Server-side rendering with component-based structure
- **JavaScript**: Client-side interactivity for:
  - Form submissions
  - AJAX API calls
  - Dynamic content updates
  - User interactions

### Database (Supabase PostgreSQL)

- **tickets table**: Stores all ticket data
- **RLS Policies**: Ensures users can only access their own tickets
- **Indexes**: Optimized queries on user_id and status

## API Endpoints

### Authentication
- `POST /api/auth/signup` - Register new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user

### Tickets
- `GET /api/tickets` - List all user's tickets
- `POST /api/tickets` - Create new ticket
- `GET /api/tickets/:id` - Get ticket details
- `PUT /api/tickets/:id` - Update ticket
- `DELETE /api/tickets/:id` - Delete ticket

## Pages

- `/` - Landing page (public)
- `/login` - Login page
- `/signup` - Registration page
- `/dashboard` - User dashboard with stats
- `/tickets` - List all tickets with filters
- `/tickets/create` - Create new ticket
- `/tickets/:id` - View ticket details
- `/tickets/:id/edit` - Edit ticket

## Security

- Row Level Security (RLS) on database tables
- Session-based authentication
- CSRF protection through session validation
- Input validation on both client and server
- Secure password handling via Supabase Auth

## Conversion from Vue.js

This application was converted from a Vue.js SPA to a PHP/Twig application with:
- Vue components → Twig templates
- Vue Router → PHP Router
- Vue state management → PHP sessions
- Client-side logic → Server-side PHP + minimal JavaScript
- Maintained client-side interactivity with vanilla JavaScript
