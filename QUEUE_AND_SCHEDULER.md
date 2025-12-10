# Laravel Queue Jobs and Task Scheduler Guide

This guide explains how queue jobs work in Laravel and how to set up and run the task scheduler.

## Table of Contents

1. [Understanding Queue Jobs](#understanding-queue-jobs)
2. [Queue Configuration](#queue-configuration)
3. [Creating Queue Jobs](#creating-queue-jobs)
4. [Dispatching Jobs](#dispatching-jobs)
5. [Running Queue Workers](#running-queue-workers)
6. [Task Scheduler](#task-scheduler)
7. [Examples in This Project](#examples-in-this-project)

---

## Understanding Queue Jobs

### What are Queue Jobs?

Queue jobs allow you to defer time-consuming tasks (like sending emails, processing images, or making API calls) so that your web requests can respond quickly. Instead of making users wait for these tasks to complete, jobs are added to a queue and processed in the background by queue workers.

### Benefits

- **Faster Response Times**: Users don't wait for slow operations
- **Better User Experience**: Immediate feedback while work happens in background
- **Scalability**: Can process many jobs concurrently
- **Reliability**: Failed jobs can be retried automatically
- **Resource Management**: Better control over server resources

### How It Works

1. **Dispatch**: A job is created and added to the queue
2. **Storage**: The job is stored in a queue (database, Redis, etc.)
3. **Processing**: A queue worker picks up the job and executes it
4. **Completion**: The job is marked as complete or failed

---

## Queue Configuration

### Queue Connection

Laravel supports multiple queue drivers:
- **sync**: Jobs run immediately (synchronous) - useful for development
- **database**: Jobs stored in database table - simple, no extra services needed
- **redis**: Jobs stored in Redis - fast and scalable
- **sqs**: Amazon SQS - for cloud deployments
- **beanstalkd**: Beanstalkd queue server

### Current Configuration

This project uses the **database** driver by default (configured in `config/queue.php`):

```php
'default' => env('QUEUE_CONNECTION', 'database'),
```

### Database Tables

The `jobs` table stores pending jobs. Make sure migrations are run:

```bash
php artisan migrate
```

This creates:
- `jobs` table - stores queued jobs
- `job_batches` table - stores batch infromation
- `failed_jobs` table - stores failed jobs for debugging

---

## Creating Queue Jobs

### Generate a Job

```bash
php artisan make:job SendEmail
```

This creates a new job class in `app/Jobs/SendEmail.php`.

### Job Structure

A basic job class looks like this:

```php
<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $email,
        public string $message
    ) {
        //
    }

    public function handle(): void
    {
        // Job logic here
        Mail::to($this->email)->send(new EmailNotification($this->message));
    }
}
```

### Key Components

- **`ShouldQueue` Interface**: Makes the job queued (runs in background)
- **`Queueable` Trait**: Provides methods for queue operations
- **`__construct()`**: Accepts data needed by the job
- **`handle()`**: Contains the actual work to be done

### Example: ResetPassword Job

In this project, we have a `ResetPassword` job:

```php
<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Password;

class ResetPassword implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $email
    ) {
        //
    }

    public function handle(): void
    {
        Password::sendResetLink(
            ['email' => $this->email]
        );
    }
}
```

This job:
- Accepts an email address
- Sends a password reset link
- Runs in the background via queue

---

## Dispatching Jobs

### Basic Dispatch

```php
use App\Jobs\ResetPassword;

// Dispatch immediately
ResetPassword::dispatch($email);
```

### Delayed Dispatch

```php
// Dispatch after 5 minutes
ResetPassword::dispatch($email)->delay(now()->addMinutes(5));

// Dispatch at specific time
ResetPassword::dispatch($email)->delay(now()->addHours(2));
```

### Dispatch to Specific Queue

```php
// Dispatch to 'emails' queue
ResetPassword::dispatch($email)->onQueue('emails');

// Dispatch to 'high' priority queue
ResetPassword::dispatch($email)->onQueue('high');
```

### Dispatch Synchronously (for testing)

```php
// Run immediately without queue
ResetPassword::dispatchSync($email);
```

### Example Usage in Controller

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Jobs\ResetPassword;
use Illuminate\Http\Request;

class PasswordResetLinkController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Dispatch job to queue
        ResetPassword::dispatch($request->email);

        // Return immediately - job processes in background
        return back()->with('status', __('We have emailed your password reset link.'));
    }
}
```

---

## Running Queue Workers

### Start Queue Worker

The queue worker processes jobs from the queue:

```bash
php artisan queue:work
```

### Important Options

```bash
# Process jobs from specific queue
php artisan queue:work --queue=emails,high,default

# Process jobs with timeout (seconds)
php artisan queue:work --timeout=60

# Stop after processing X jobs (useful for memory management)
php artisan queue:work --max-jobs=1000

# Stop after X seconds
php artisan queue:work --max-time=3600

# Number of tries before marking as failed
php artisan queue:work --tries=3

# Process jobs in background (daemon mode)
php artisan queue:work --daemon
```

### Using Laravel Sail

If using Laravel Sail:

```bash
./vendor/bin/sail artisan queue:work
```

### Production Setup

For production, use a process manager like **Supervisor** to keep the worker running:

**Supervisor Configuration** (`/etc/supervisor/conf.d/laravel-worker.conf`):

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/project/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/your/project/storage/logs/worker.log
stopwaitsecs=3600
```

Then:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-worker:*
```

### Queue Worker Commands

```bash
# Check queue status
php artisan queue:monitor

# Retry failed jobs
php artisan queue:retry all

# Retry specific failed job
php artisan queue:retry {job-id}

# Clear failed jobs
php artisan queue:flush

# Restart workers (useful after code changes)
php artisan queue:restart
```

---

## Task Scheduler

Laravel's task scheduler allows you to schedule tasks (like cron jobs) using a clean, expressive syntax.

### Defining Scheduled Tasks

Edit `routes/console.php` or `app/Console/Kernel.php`:

```php
<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('inspire')->hourly();

// Run daily at midnight
Schedule::command('emails:send')->daily();

// Run every minute
Schedule::call(function () {
    // Your code here
})->everyMinute();

// Run on specific days
Schedule::command('reports:generate')->weeklyOn(1, '8:00');

// Run between specific hours
Schedule::command('backup:run')->hourly()->between('2:00', '4:00');
```

### Available Schedule Frequencies

```php
->cron('* * * * *');        // Custom cron expression
->everyMinute();             // Every minute
->everyTwoMinutes();         // Every 2 minutes
->everyFiveMinutes();        // Every 5 minutes
->everyTenMinutes();         // Every 10 minutes
->everyFifteenMinutes();     // Every 15 minutes
->everyThirtyMinutes();      // Every 30 minutes
->hourly();                  // Every hour
->hourlyAt(17);              // Every hour at :17
->everyTwoHours();           // Every 2 hours
->everyThreeHours();         // Every 3 hours
->everyFourHours();          // Every 4 hours
->everySixHours();           // Every 6 hours
->daily();                   // Daily at midnight
->dailyAt('13:00');         // Daily at 1:00 PM
->twiceDaily(1, 13);        // Twice daily at 1:00 AM and 1:00 PM
->weekly();                  // Weekly on Sunday at 00:00
->weeklyOn(1, '8:00');      // Weekly on Monday at 8:00 AM
->monthly();                 // Monthly on 1st at 00:00
->monthlyOn(4, '15:00');    // Monthly on 4th at 3:00 PM
->quarterly();               // Quarterly
->yearly();                  // Yearly
->timezone('America/New_York'); // Set timezone
```

### Scheduling Queue Jobs

You can schedule jobs to run at specific times:

```php
Schedule::job(new ResetPassword('user@example.com'))->daily();
```

### Running the Scheduler

The scheduler needs to be called every minute by your system's cron:

**Add to crontab** (`crontab -e`):

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Using Laravel Sail

For local development with Sail, you can run the scheduler manually:

```bash
./vendor/bin/sail artisan schedule:work
```

This runs the scheduler in the foreground and executes tasks as needed.

### Production Setup

For production, add this single cron entry:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Testing Scheduled Tasks

```bash
# List all scheduled tasks
php artisan schedule:list

# Run scheduler manually (for testing)
php artisan schedule:run

# Run specific scheduled command
php artisan schedule:test
```

### Example: Scheduled Tasks

```php
<?php

use Illuminate\Support\Facades\Schedule;
use App\Jobs\ResetPassword;

// Clean up old records daily
Schedule::command('model:prune')->daily();

// Send daily reports
Schedule::call(function () {
    // Send reports
})->dailyAt('09:00');

// Process queued jobs every 5 minutes
Schedule::job(new ResetPassword('admin@example.com'))
    ->everyFiveMinutes()
    ->withoutOverlapping();

// Run maintenance tasks weekly
Schedule::command('backup:run')
    ->weekly()
    ->mondays()
    ->at('02:00');
```

---

## Examples in This Project

### ResetPassword Job

**Location**: `app/Jobs/ResetPassword.php`

**Purpose**: Sends password reset emails asynchronously

**Usage**:
```php
use App\Jobs\ResetPassword;

// In controller
ResetPassword::dispatch($request->email);
```

**How it works**:
1. User requests password reset
2. Controller dispatches `ResetPassword` job
3. Job is added to queue
4. Queue worker processes job
5. Password reset email is sent

### Running the Queue Worker

```bash
# Development
php artisan queue:work

# With Laravel Sail
./vendor/bin/sail artisan queue:work

# Production (with Supervisor)
# See Supervisor configuration above
```

### Monitoring Queue

```bash
# Check failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all

# Clear failed jobs
php artisan queue:flush
```

---

## Best Practices

### 1. Always Use Queues for Slow Operations

- Sending emails
- Processing images/videos
- API calls to external services
- Generating reports
- Data imports/exports

### 2. Set Appropriate Timeouts

```php
public $timeout = 120; // 2 minutes
```

### 3. Handle Failures

```php
public function failed(\Throwable $exception): void
{
    // Log the failure
    Log::error('ResetPassword job failed', [
        'email' => $this->email,
        'error' => $exception->getMessage()
    ]);
}
```

### 4. Use Job Middleware

```php
public function middleware(): array
{
    return [new RateLimited('emails')];
}
```

### 5. Monitor Queue Performance

- Check `failed_jobs` table regularly
- Monitor queue length
- Set up alerts for failed jobs
- Use queue monitoring tools

### 6. Production Checklist

- [ ] Queue worker running via Supervisor
- [ ] Cron job set up for scheduler
- [ ] Failed jobs table monitored
- [ ] Appropriate queue driver configured
- [ ] Timeouts set correctly
- [ ] Error handling implemented

---

## Troubleshooting

### Jobs Not Processing

1. **Check if worker is running**:
   ```bash
   ps aux | grep "queue:work"
   ```

2. **Check queue connection**:
   ```bash
   php artisan tinker
   >>> config('queue.default')
   ```

3. **Check jobs table**:
   ```sql
   SELECT * FROM jobs;
   ```

### Jobs Failing

1. **Check failed_jobs table**:
   ```bash
   php artisan queue:failed
   ```

2. **Review logs**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Retry failed jobs**:
   ```bash
   php artisan queue:retry all
   ```

### Scheduler Not Running

1. **Verify cron entry**:
   ```bash
   crontab -l
   ```

2. **Test scheduler manually**:
   ```bash
   php artisan schedule:run
   ```

3. **Check scheduler list**:
   ```bash
   php artisan schedule:list
   ```

---

## Additional Resources

- [Laravel Queue Documentation](https://laravel.com/docs/queues)
- [Laravel Task Scheduler Documentation](https://laravel.com/docs/scheduling)
- [Supervisor Documentation](http://supervisord.org/)

---

## Quick Reference

### Queue Commands

```bash
php artisan queue:work              # Start worker
php artisan queue:restart           # Restart workers
php artisan queue:failed            # List failed jobs
php artisan queue:retry all         # Retry all failed jobs
php artisan queue:flush             # Clear failed jobs
php artisan queue:monitor           # Monitor queue
```

### Scheduler Commands

```bash
php artisan schedule:run            # Run scheduler
php artisan schedule:list           # List scheduled tasks
php artisan schedule:test           # Test scheduled tasks
php artisan schedule:work           # Run scheduler continuously
```

### Environment Variables

```env
QUEUE_CONNECTION=database          # Queue driver
DB_QUEUE_TABLE=jobs                # Jobs table name
DB_QUEUE_RETRY_AFTER=90            # Retry after seconds
```

---

**Note**: Always ensure your queue worker and scheduler are running in production for background jobs and scheduled tasks to execute properly.

