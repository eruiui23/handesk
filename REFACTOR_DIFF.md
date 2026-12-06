# Refactoring Diff per Commit

Each commit lists its changed files. For every file, the left column shows the code before the commit and the right column the code after it. Lines starting with `-` were removed, `+` were added, and the rest are unchanged context.

## Commits

1. [`1a26f8e` chore: make project runnable in docker and fix broken teams route](#1a26f8e)
2. [`837896f` build: restore test factories and php 8 compatible faker (Test Smell)](#837896f)
3. [`48724c9` test: implement skipped TicketsRepository tests (Test Smell)](#48724c9)
4. [`66fce5c` test: extract user setup helpers into CreatesUsers trait (Test Smell)](#66fce5c)
5. [`381fdfc` test: add characterization tests for comments, notifications, filters and tags (Test Smell)](#381fdfc)
6. [`4003829` refactor: remove commented-out and dead code (Dead Code)](#4003829)
7. [`edbd5a0` chore: stop tracking generated _ide_helper.php (Dead Code)](#edbd5a0)
8. [`68ac681` chore: ignore generated IDE helper files (Dead Code)](#68ac681)
9. [`bf36931` refactor: replace magic level and status numbers with symbolic constants (Magic Number)](#bf36931)
10. [`bee43dc` test: make idea event assertion order-independent (Test Smell)](#bee43dc)
11. [`16e6fb3` test: make comment order assertions order-independent (Test Smell)](#16e6fb3)
12. [`7804343` refactor: replace status and priority type codes with class constant maps (Magic Number)](#7804343)
13. [`5a9fa7b` refactor: extract open and escalated query scopes (Magic Number)](#5a9fa7b)
14. [`170203a` refactor: extract BaseNotification superclass for notifications (Duplicate Code)](#170203a)
15. [`99035f6` refactor: pull up toArray into BaseNotification (Duplicate Code)](#99035f6)
16. [`c558c58` refactor: parameterize notification channel selection in BaseNotification (Duplicate Code)](#c558c58)
17. [`691c871` test: add characterization tests for ticket and comment notification messages (Test Smell)](#691c871)
18. [`cf68938` refactor: extract TicketNotification superclass for ticket notifications (Duplicate Code)](#cf68938)
19. [`5083935` refactor: extract CommentNotification superclass for comment notifications (Duplicate Code)](#5083935)
20. [`03f0646` refactor: pull up tag attach and detach into TagsController (Duplicate Code)](#03f0646)
21. [`221ad6b` refactor: introduce explicit user parameter for ticket events (Hidden Dependency)](#221ad6b)
22. [`c5679e7` refactor: replace schema introspection with explicit filterable columns (Hidden Dependency)](#c5679e7)
23. [`32d1b79` refactor: extract comment validation and creation methods from addComment (God Class)](#32d1b79)
24. [`4a3f85f` refactor: extract TicketIssue class from Ticket (God Class)](#4a3f85f)
25. [`ca44912` refactor: move idea creation from Ticket to Idea::createFromTicket (God Class)](#ca44912)
26. [`7d14ede` test: add characterization tests for ticket and idea form validation (Test Smell)](#7d14ede)
27. [`e213dfc` refactor: extract ticket and idea validation into form requests (God Class)](#e213dfc)
28. [`5990128` fix: score reopened kpi only when ticket becomes solved (Security & Config)](#5990128)
29. [`bc03560` fix: authorize lead updates with the lead policy (Security & Config)](#bc03560)
30. [`67992f9` fix: compare api token with hash_equals (Security & Config)](#67992f9)

---

<a id="1a26f8e"></a>

## 1. chore: make project runnable in docker and fix broken teams route

Commit `1a26f8e`

#### `.env.docker`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 APP_KEY=
 APP_DEBUG=true
 APP_LOG_LEVEL=debug
-APP_URL=http://localhost
 APP_LOCALE=en
 APP_FALLBACK_LOCALE=en
 
```

</td>
<td>

```diff
 APP_KEY=
 APP_DEBUG=true
 APP_LOG_LEVEL=debug
+APP_URL=http://localhost:8000
 APP_LOCALE=en
 APP_FALLBACK_LOCALE=en
 
```

</td>
</tr>
</table>

#### `.gitignore`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 npm-debug.log
 yarn-error.log
 .env
```

</td>
<td>

```diff
 npm-debug.log
 yarn-error.log
 .env
+/schemaspy-output
```

</td>
</tr>
</table>

#### `Dockerfile`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
-FROM php:7.2.0-fpm
-MAINTAINER Mofesola Babalola <me@mofesola.com>
-
-RUN apt update && apt install -y wget gnupg
-RUN wget -O- https://download.newrelic.com/548C16BF.gpg | apt-key add -
-RUN echo "deb http://apt.newrelic.com/debian/ newrelic non-free" >> /etc/apt/sources.list.d/newrelic.list
-
-RUN apt update && apt install -y git \
-                                 zip \
-                                 gettext \
-                                 newrelic-php5 \
-                                 libxml2-dev \
-                                 libc-client-dev \
-                                 libkrb5-dev \
-                                 openssl \
-                                 netcat
-
-RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
-RUN docker-php-ext-configure imap --with-kerberos --with-imap-ssl \
-        && docker-php-ext-install pdo pdo_mysql soap mbstring tokenizer xml imap
-
-RUN pecl install xdebug-2.9.0
-
-RUN newrelic-install install
-COPY scripts/newrelic.ini /usr/local/etc/php/conf.d/
 
 WORKDIR /var/www/html/handesk
 
```

</td>
<td>

```diff
+FROM php:8.2-fpm-bookworm
+
+ENV COMPOSER_ALLOW_SUPERUSER=1
+
+RUN apt-get update && apt-get install -y \
+    git \
+    zip \
+    unzip \
+    gettext \
+    libxml2-dev \
+    libc-client2007e-dev \
+    libkrb5-dev \
+    libssl-dev \
+    libonig-dev \
+    netcat-openbsd \
+    && rm -rf /var/lib/apt/lists/*
+
+RUN docker-php-ext-configure imap \
+        --with-kerberos \
+        --with-imap-ssl \
+    && docker-php-ext-install -j$(nproc) \
+        pdo \
+        pdo_mysql \
+        soap \
+        mbstring \
+        xml \
+        imap
+
+COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
 
 WORKDIR /var/www/html/handesk
 
```

</td>
</tr>
<tr>
<td>

```diff
 
 EXPOSE 9000
 
-ENTRYPOINT /start.sh
```

</td>
<td>

```diff
 
 EXPOSE 9000
 
+ENTRYPOINT ["/start.sh"]
```

</td>
</tr>
</table>

#### `app/User.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
      */
     public static function boot()
     {
         self::creating(function (self $model) {
             // Generate a value for the UUID column, as defined in uuidColumn( ),
             // just before a new instance is saved to the database.
```

</td>
<td>

```diff
      */
     public static function boot()
     {
+        parent::boot();
+
         self::creating(function (self $model) {
             // Generate a value for the UUID column, as defined in uuidColumn( ),
             // just before a new instance is saved to the database.
```

</td>
</tr>
</table>

#### `database/seeds/DatabaseSeeder.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
      */
     public function run()
     {
-        User::create([
-            'name'     => 'Admin',
-            'email'    => 'admin@handesk.io',
-            'password' => bcrypt('admin'),
-            'admin'    => true,
-        ]);
 
-        Settings::create();
     }
 }
```

</td>
<td>

```diff
      */
     public function run()
     {
+        User::firstOrCreate(
+            ['email' => 'admin@handesk.io'],
+            [
+                'name'     => 'Admin',
+                'password' => bcrypt('admin'),
+                'admin'    => true,
+            ]
+        );
 
+        Settings::firstOrCreate([]);
     }
 }
```

</td>
</tr>
</table>

#### `docker-compose.yml`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
-version: '2'
 services:
   nginx:
       build: nginx/.
```

</td>
<td>

```diff
 services:
   nginx:
       build: nginx/.
```

</td>
</tr>
<tr>
<td>

```diff
           - ./:/var/www/html/handesk/
           - nginx:/etc/letsencrypt
       env_file: .env.nginx
       networks:
         - handesk-network
 
```

</td>
<td>

```diff
           - ./:/var/www/html/handesk/
           - nginx:/etc/letsencrypt
       env_file: .env.nginx
+      environment:
+        APP_ENV: ${APP_ENV:-local}
+      depends_on:
+        - php-fpm
       networks:
         - handesk-network
 
```

</td>
</tr>
<tr>
<td>

```diff
       env_file: .env
       environment:
          XDEBUG_HOST: ${XDEBUG_HOST}
       networks:
         - handesk-network
 
   mysql:
-    image: mysql:5.7.13
     container_name: handesk-mysql
     volumes:
       - mysql:/var/lib/mysql
```

</td>
<td>

```diff
       env_file: .env
       environment:
          XDEBUG_HOST: ${XDEBUG_HOST}
+      depends_on:
+        - mysql
       networks:
         - handesk-network
 
   mysql:
+    image: mysql:5.7.44
     container_name: handesk-mysql
     volumes:
       - mysql:/var/lib/mysql
```

</td>
</tr>
<tr>
<td>

```diff
     networks:
       - handesk-network
 
 volumes:
   mysql:
     driver: local
```

</td>
<td>

```diff
     networks:
       - handesk-network
 
+  schemaspy:
+    image: schemaspy/schemaspy:7.0.2
+    profiles:
+      - tools
+    command:
+      - -t
+      - mysql
+      - -host
+      - mysql
+      - -port
+      - ${DB_PORT:-3306}
+      - -db
+      - ${DB_DATABASE}
+      - -s
+      - ${DB_DATABASE}
+      - -u
+      - ${DB_USERNAME}
+      - -p
+      - ${DB_PASSWORD}
+      - -hq
+      - -meta
+      - /schemaspy.meta.xml
+      - -desc
+      - Handesk data model
+    volumes:
+      - ./schemaspy-output:/output
+      - ./schemaspy.meta.xml:/schemaspy.meta.xml:ro
+    depends_on:
+      - mysql
+    networks:
+      - handesk-network
+
 volumes:
   mysql:
     driver: local
```

</td>
</tr>
</table>

#### `docker-installation.md`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 ```shell
-./run-local up --build
 
 # To run in the background, run this:
-./run-local up --build -d
 ```
 > You can use the `.env.docker`
 
 ## Using xdebug for local development
 These guidelines are for PHPSTORM
 * Find the command that works for your specific OS or manually input your local IP address in this line in `run-local`; `export XDEBUG_HOST=$(ipconfig getifaddr en0) # Specific to MacOS [export XDEBUG_HOST=$(ip -o -4 addr list ppp0 | awk '{print $4}' | cut -d/ -f1) # Specific to Linux distros]`
```

</td>
<td>

```diff
 
 ```shell
+docker compose up --build
 
 # To run in the background, run this:
+docker compose up --build -d
 ```
 > You can use the `.env.docker`
 
+## Database schema documentation
+
+With the database running, generate a SchemaSpy report with:
+
+```shell
+docker compose --profile tools run --rm schemaspy
+```
+
+Open `schemaspy-output/index.html` to browse the generated data model. `schemaspy.meta.xml` supplies the logical Eloquent relationships that are not enforced as database foreign keys.
+
 ## Using xdebug for local development
 These guidelines are for PHPSTORM
 * Find the command that works for your specific OS or manually input your local IP address in this line in `run-local`; `export XDEBUG_HOST=$(ipconfig getifaddr en0) # Specific to MacOS [export XDEBUG_HOST=$(ip -o -4 addr list ppp0 | awk '{print $4}' | cut -d/ -f1) # Specific to Linux distros]`
```

</td>
</tr>
<tr>
<td>

```diff
 * Create a new server and map the path on your host machine to the exact path on your docker container e.g /Library/WebServer/Documents/handesk -> /var/www/html/handesk
 * Go to RUN/Edit Configurations... within the IDE and click on the `+` icon to create a new config. Choose PHP Remote Debug
 * Use the docker-server you created in step three and input `PHPSTORM` as the IDE KEY.
-* Startup the containers using `./run-local up --build` and start listening for connections
 
 ## SSL Setup in production
 * Edit the `.env.nginx` file to contain the domain that points to your server and application. Edit the email variable also
```

</td>
<td>

```diff
 * Create a new server and map the path on your host machine to the exact path on your docker container e.g /Library/WebServer/Documents/handesk -> /var/www/html/handesk
 * Go to RUN/Edit Configurations... within the IDE and click on the `+` icon to create a new config. Choose PHP Remote Debug
 * Use the docker-server you created in step three and input `PHPSTORM` as the IDE KEY.
+* Startup the containers using `docker compose up --build` and start listening for connections
 
 ## SSL Setup in production
 * Edit the `.env.nginx` file to contain the domain that points to your server and application. Edit the email variable also
```

</td>
</tr>
</table>

#### `nginx/entrypoint.sh`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 #!/usr/bin/env bash
-certbot --nginx --agree-tos --email ${EMAIL} --noninteractive --redirect --expand --domains ${DOMAINS} & > /dev/stout &
 
-#write out current crontab
-crontab -l > mycron
-#echo new cron into cron file
-echo '43 6 * * * certbot renew --post-hook "nginx -s reload"' >> mycron
-#install new cron file
-crontab mycron
-rm mycron
 
-nginx -g "daemon off;"
```

</td>
<td>

```diff
 #!/usr/bin/env bash
 
+set -e
 
+if [ "${APP_ENV:-production}" != "local" ]; then
+    certbot --nginx --agree-tos --email "${EMAIL}" --noninteractive --redirect --expand --domains "${DOMAINS}" > /dev/stdout 2>&1 &
+    crontab -l > mycron 2>/dev/null || true
+    echo '43 6 * * * certbot renew --post-hook "nginx -s reload"' >> mycron
+    crontab mycron
+    rm mycron
+fi
+
+exec nginx -g "daemon off;"
```

</td>
</tr>
</table>

#### `routes/web.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
     Route::get('reports', 'ReportsController@index')->name('reports.index');
     Route::get('analytics', 'ReportsController@analytics')->name('reports.analytics');
-    Route::get('teamsdelete/{$data}', 'TeamController@delete')->name('teams.delete');
 
-    
 });
```

</td>
<td>

```diff
 
     Route::get('reports', 'ReportsController@index')->name('reports.index');
     Route::get('analytics', 'ReportsController@analytics')->name('reports.analytics');
 
 });
```

</td>
</tr>
</table>

#### `scripts/start.sh`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 #!/bin/bash
 
 # Copy files to /var/www/html directory everywhere except in local
 # If you're using mounted volumes in production, this will ensure your setup has the most recent files after deployment
 if [ "${APP_ENV}" != "local" ]; then
-cp -R /var/www/data/* /var/www/html/handesk/
 fi
 
-# Run composer install
-composer install
 
-# Generate app ket and clear cache
-php artisan key:generate
 php artisan config:clear
-php artisan config:cache
 
 # Wait for database to be up and running
-until nc -z ${DB_HOST} ${MYSQL_PORT}; do sleep 1; echo "Waiting for DB to come up..."; done
-
-# Run migrations
-php artisan migrate --seed
 
-# Enable xDebug in for local development alone
-if [ "${APP_ENV}" == "local" ]; then
-    # Enable xdebug
-    ln -sf /var/www/html/handesk/scripts/xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini
-    # Configure xdebug
-    sed -i "s/xdebug\.remote_host\=.*/xdebug\.remote_host\=$XDEBUG_HOST/g" /usr/local/etc/php/conf.d/xdebug.ini
-    docker-php-ext-enable xdebug
-    # Start PHP-FPM
-    php-fpm
 
-    else
-    # Start PHP-FPM
-    php-fpm
-
-fi
```

</td>
<td>

```diff
 #!/bin/bash
 
+set -e
+
 # Copy files to /var/www/html directory everywhere except in local
 # If you're using mounted volumes in production, this will ensure your setup has the most recent files after deployment
 if [ "${APP_ENV}" != "local" ]; then
+    cp -R /var/www/data/* /var/www/html/handesk/
 fi
 
+# Install dependencies on a clean checkout
+if [ ! -f vendor/autoload.php ]; then
+    composer install --no-interaction --prefer-dist
+fi
 
+# Clear cached configuration
 php artisan config:clear
 
 # Wait for database to be up and running
+until nc -z "${DB_HOST}" "${DB_PORT:-3306}"; do sleep 1; echo "Waiting for DB to come up..."; done
 
+# Run migrations and the idempotent seed
+php artisan migrate --seed --force
 
+exec php-fpm
```

</td>
</tr>
</table>

---

<a id="837896f"></a>

## 2. build: restore test factories and php 8 compatible faker (Test Smell)

Commit `837896f`

#### `.gitignore`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 yarn-error.log
 .env
 /schemaspy-output
```

</td>
<td>

```diff
 yarn-error.log
 .env
 /schemaspy-output
+/.phpunit.result.cache
```

</td>
</tr>
</table>

#### `composer.json`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         "badchoice/hurricane": "^1.0",
         "badchoice/thrust": "^0.5",
         "drewm/mailchimp-api": "^2.4",
         "fideloper/proxy": "^4.2",
-        "fzaninotto/faker": "^1.5",
         "guzzlehttp/guzzle": "^7.0.1",
         "guzzlehttp/oauth-subscriber": "^0.5",
         "khill/fontawesomephp": "^1.0",
```

</td>
<td>

```diff
         "badchoice/hurricane": "^1.0",
         "badchoice/thrust": "^0.5",
         "drewm/mailchimp-api": "^2.4",
+        "fakerphp/faker": "^1.9.1",
         "fideloper/proxy": "^4.2",
         "guzzlehttp/guzzle": "^7.0.1",
         "guzzlehttp/oauth-subscriber": "^0.5",
         "khill/fontawesomephp": "^1.0",
```

</td>
</tr>
<tr>
<td>

```diff
         "predis/predis": "^1.1"
     },
     "require-dev": {
         "mockery/mockery": "^1.2",
         "phpunit/phpunit": "^9.0"
     },
```

</td>
<td>

```diff
         "predis/predis": "^1.1"
     },
     "require-dev": {
+        "laravel/legacy-factories": "^1.4",
         "mockery/mockery": "^1.2",
         "phpunit/phpunit": "^9.0"
     },
```

</td>
</tr>
</table>

#### `composer.lock`

_Generated file, diff omitted._

---

<a id="48724c9"></a>

## 3. test: implement skipped TicketsRepository tests (Test Smell)

Commit `48724c9`

#### `tests/Unit/TicketsRepositoryTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace Tests\Unit;
 
 use App\Ticket;
 use App\User;
-use Illuminate\Support\Facades\Notification;
 use Tests\TestCase;
 use Illuminate\Foundation\Testing\RefreshDatabase;
 
```

</td>
<td>

```diff
 
 namespace Tests\Unit;
 
+use App\Repositories\TicketsRepository;
+use App\Team;
 use App\Ticket;
 use App\User;
+use Carbon\Carbon;
 use Tests\TestCase;
 use Illuminate\Foundation\Testing\RefreshDatabase;
 
```

</td>
</tr>
<tr>
<td>

```diff
 
     /** @test */
     public function can_get_all_tickets_for_admin(){
-        $this->markTestSkipped('Not implemented yet');
     }
 
     /** @test */
     public function can_get_all_tickets_for_non_admin(){
-        $this->markTestSkipped('Not implemented yet');
     }
 
     /** @test */
     public function can_get_assigned_tickets(){
-        $this->markTestSkipped('Not implemented yet');
     }
 
     /** @test */
     public function can_get_unassigned_tickets_for_admin(){
-        $this->markTestSkipped('Not implemented yet');
     }
 
     /** @test */
     public function can_get_unassigned_tickets_for_non_admin(){
-        $this->markTestSkipped('Not implemented yet');
     }
 
     /** @test */
     public function can_get_archived_tickets(){
-        $this->markTestSkipped('Not implemented yet');
     }
-    
     /** @test */
     public function can_get_recently_updated_tickets(){
-        $this->markTestSkipped('Not implemented yet');
     }
-}
```

</td>
<td>

```diff
 
     /** @test */
     public function can_get_all_tickets_for_admin(){
+        $this->actingAs(factory(User::class)->states('admin')->create());
+        factory(Ticket::class, 2)->create();
+        factory(Ticket::class)->states('closed')->create();
+
+        $this->assertCount(2, (new TicketsRepository)->all()->get());
     }
 
     /** @test */
     public function can_get_all_tickets_for_non_admin(){
+        $user = factory(User::class)->create();
+        $team = factory(Team::class)->create();
+        $team->memberships()->create(['user_id' => $user->id]);
+        factory(Ticket::class)->create(['team_id' => $team->id]);
+        factory(Ticket::class)->create();
+        $this->actingAs($user);
+
+        $this->assertCount(1, (new TicketsRepository)->all()->get());
     }
 
     /** @test */
     public function can_get_assigned_tickets(){
+        $user = factory(User::class)->create();
+        factory(Ticket::class)->create(['user_id' => $user->id]);
+        factory(Ticket::class)->states('closed')->create(['user_id' => $user->id]);
+        factory(Ticket::class)->create();
+        $this->actingAs($user);
+
+        $this->assertCount(1, (new TicketsRepository)->assignedToMe()->get());
     }
 
     /** @test */
     public function can_get_unassigned_tickets_for_admin(){
+        $user = factory(User::class)->states('admin')->create();
+        factory(Ticket::class)->create(['user_id' => $user->id]);
+        factory(Ticket::class, 2)->create();
+        $this->actingAs($user);
+
+        $this->assertCount(2, (new TicketsRepository)->unassigned()->get());
     }
 
     /** @test */
     public function can_get_unassigned_tickets_for_non_admin(){
+        $user = factory(User::class)->create();
+        $team = factory(Team::class)->create();
+        $team->memberships()->create(['user_id' => $user->id]);
+        factory(Ticket::class)->create(['team_id' => $team->id]);
+        factory(Ticket::class)->create(['team_id' => $team->id, 'user_id' => $user->id]);
+        factory(Ticket::class)->create();
+        $this->actingAs($user);
+
+        $this->assertCount(1, (new TicketsRepository)->unassigned()->get());
     }
 
     /** @test */
     public function can_get_archived_tickets(){
+        $this->actingAs(factory(User::class)->states('admin')->create());
+        factory(Ticket::class)->create();
+        factory(Ticket::class)->create(['status' => Ticket::STATUS_SOLVED]);
+        factory(Ticket::class, 2)->states('closed')->create();
+
+        $this->assertCount(1, (new TicketsRepository)->solved()->get());
+        $this->assertCount(2, (new TicketsRepository)->closed()->get());
     }
+
     /** @test */
     public function can_get_recently_updated_tickets(){
+        $this->actingAs(factory(User::class)->states('admin')->create());
+        factory(Ticket::class)->create();
+        factory(Ticket::class)->create(['updated_at' => Carbon::parse('-3 days')]);
+
+        $this->assertCount(1, (new TicketsRepository)->recentlyUpdated()->get());
+    }
+
+    /** @test */
+    public function escalated_tickets_are_only_visible_to_assistants(){
+        factory(Ticket::class)->create(['level' => 1]);
+        factory(Ticket::class)->create();
+
+        $this->actingAs(factory(User::class)->create());
+        $this->assertCount(0, (new TicketsRepository)->escalated()->get());
+
+        $this->actingAs(factory(User::class)->states('assistant')->create());
+        $this->assertCount(1, (new TicketsRepository)->escalated()->get());
     }
+}
```

</td>
</tr>
</table>

---

<a id="66fce5c"></a>

## 4. test: extract user setup helpers into CreatesUsers trait (Test Smell)

Commit `66fce5c`

#### `tests/Concerns/CreatesUsers.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Concerns;
+
+use App\Team;
+use App\User;
+
+trait CreatesUsers
+{
+    protected function actingAsAdmin()
+    {
+        $this->actingAs($user = factory(User::class)->states('admin')->create());
+
+        return $user;
+    }
+
+    protected function actingAsTeamMember()
+    {
+        $user = factory(User::class)->create();
+        $team = factory(Team::class)->create();
+        $team->memberships()->create(['user_id' => $user->id]);
+        $this->actingAs($user);
+
+        return [$user, $team];
+    }
+}
```

</td>
</tr>
</table>

#### `tests/Unit/TicketsRepositoryTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 namespace Tests\Unit;
 
 use App\Repositories\TicketsRepository;
-use App\Team;
 use App\Ticket;
 use App\User;
 use Carbon\Carbon;
 use Tests\TestCase;
 use Illuminate\Foundation\Testing\RefreshDatabase;
 
 class TicketsRepositoryTest extends TestCase
 {
-    use RefreshDatabase;
 
     /** @test */
     public function can_get_all_tickets_for_admin(){
-        $this->actingAs(factory(User::class)->states('admin')->create());
         factory(Ticket::class, 2)->create();
         factory(Ticket::class)->states('closed')->create();
 
```

</td>
<td>

```diff
 namespace Tests\Unit;
 
 use App\Repositories\TicketsRepository;
 use App\Ticket;
 use App\User;
 use Carbon\Carbon;
+use Tests\Concerns\CreatesUsers;
 use Tests\TestCase;
 use Illuminate\Foundation\Testing\RefreshDatabase;
 
 class TicketsRepositoryTest extends TestCase
 {
+    use RefreshDatabase, CreatesUsers;
 
     /** @test */
     public function can_get_all_tickets_for_admin(){
+        $this->actingAsAdmin();
         factory(Ticket::class, 2)->create();
         factory(Ticket::class)->states('closed')->create();
 
```

</td>
</tr>
<tr>
<td>

```diff
 
     /** @test */
     public function can_get_all_tickets_for_non_admin(){
-        $user = factory(User::class)->create();
-        $team = factory(Team::class)->create();
-        $team->memberships()->create(['user_id' => $user->id]);
         factory(Ticket::class)->create(['team_id' => $team->id]);
         factory(Ticket::class)->create();
-        $this->actingAs($user);
 
         $this->assertCount(1, (new TicketsRepository)->all()->get());
     }
```

</td>
<td>

```diff
 
     /** @test */
     public function can_get_all_tickets_for_non_admin(){
+        [$user, $team] = $this->actingAsTeamMember();
         factory(Ticket::class)->create(['team_id' => $team->id]);
         factory(Ticket::class)->create();
 
         $this->assertCount(1, (new TicketsRepository)->all()->get());
     }
```

</td>
</tr>
<tr>
<td>

```diff
 
     /** @test */
     public function can_get_unassigned_tickets_for_admin(){
-        $user = factory(User::class)->states('admin')->create();
         factory(Ticket::class)->create(['user_id' => $user->id]);
         factory(Ticket::class, 2)->create();
-        $this->actingAs($user);
 
         $this->assertCount(2, (new TicketsRepository)->unassigned()->get());
     }
 
     /** @test */
     public function can_get_unassigned_tickets_for_non_admin(){
-        $user = factory(User::class)->create();
-        $team = factory(Team::class)->create();
-        $team->memberships()->create(['user_id' => $user->id]);
         factory(Ticket::class)->create(['team_id' => $team->id]);
         factory(Ticket::class)->create(['team_id' => $team->id, 'user_id' => $user->id]);
         factory(Ticket::class)->create();
-        $this->actingAs($user);
 
         $this->assertCount(1, (new TicketsRepository)->unassigned()->get());
     }
 
     /** @test */
     public function can_get_archived_tickets(){
-        $this->actingAs(factory(User::class)->states('admin')->create());
         factory(Ticket::class)->create();
         factory(Ticket::class)->create(['status' => Ticket::STATUS_SOLVED]);
         factory(Ticket::class, 2)->states('closed')->create();
```

</td>
<td>

```diff
 
     /** @test */
     public function can_get_unassigned_tickets_for_admin(){
+        $user = $this->actingAsAdmin();
         factory(Ticket::class)->create(['user_id' => $user->id]);
         factory(Ticket::class, 2)->create();
 
         $this->assertCount(2, (new TicketsRepository)->unassigned()->get());
     }
 
     /** @test */
     public function can_get_unassigned_tickets_for_non_admin(){
+        [$user, $team] = $this->actingAsTeamMember();
         factory(Ticket::class)->create(['team_id' => $team->id]);
         factory(Ticket::class)->create(['team_id' => $team->id, 'user_id' => $user->id]);
         factory(Ticket::class)->create();
 
         $this->assertCount(1, (new TicketsRepository)->unassigned()->get());
     }
 
     /** @test */
     public function can_get_archived_tickets(){
+        $this->actingAsAdmin();
         factory(Ticket::class)->create();
         factory(Ticket::class)->create(['status' => Ticket::STATUS_SOLVED]);
         factory(Ticket::class, 2)->states('closed')->create();
```

</td>
</tr>
<tr>
<td>

```diff
 
     /** @test */
     public function can_get_recently_updated_tickets(){
-        $this->actingAs(factory(User::class)->states('admin')->create());
         factory(Ticket::class)->create();
         factory(Ticket::class)->create(['updated_at' => Carbon::parse('-3 days')]);
 
```

</td>
<td>

```diff
 
     /** @test */
     public function can_get_recently_updated_tickets(){
+        $this->actingAsAdmin();
         factory(Ticket::class)->create();
         factory(Ticket::class)->create(['updated_at' => Carbon::parse('-3 days')]);
 
```

</td>
</tr>
</table>

---

<a id="381fdfc"></a>

## 5. test: add characterization tests for comments, notifications, filters and tags (Test Smell)

Commit `381fdfc`

#### `tests/Feature/Back/LeadTagsTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Feature\Back;
+
+use App\Lead;
+use App\User;
+use Illuminate\Foundation\Testing\RefreshDatabase;
+use Tests\TestCase;
+
+class LeadTagsTest extends TestCase
+{
+    use RefreshDatabase;
+
+    /** @test */
+    public function can_add_and_detach_a_lead_tag()
+    {
+        $user = factory(User::class)->states('admin')->create();
+        $lead = factory(Lead::class)->create();
+
+        $this->actingAs($user)->post("leads/{$lead->id}/tags", ['tag' => 'hello'])->assertStatus(200);
+        $this->assertCount(1, $lead->fresh()->tags);
+
+        $this->actingAs($user)->delete("leads/{$lead->id}/tags/hello")->assertStatus(200);
+        $this->assertCount(0, $lead->fresh()->tags);
+    }
+}
```

</td>
</tr>
</table>

#### `tests/Unit/NotificationChannelsTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Unit;
+
+use App\Notifications;
+use PHPUnit\Framework\TestCase;
+
+class NotificationChannelsTest extends TestCase
+{
+    public function notifications()
+    {
+        // class, settings flag, checks shouldBeNotified, can use slack
+        return [
+            [Notifications\CommentMention::class,          'mention_notification',          false, true],
+            [Notifications\IdeaCreated::class,             'new_idea_notification',         true,  true],
+            [Notifications\LeadAssigned::class,            'lead_assigned_notification',    false, false],
+            [Notifications\LeadCreated::class,             'new_lead_notification',         false, true],
+            [Notifications\NewComment::class,              'ticket_updated_notification',   true,  true],
+            [Notifications\RateTicket::class,              null,                            true,  false],
+            [Notifications\TicketAssigned::class,          'ticket_assigned_notification',  false, true],
+            [Notifications\TicketCreated::class,           'new_ticket_notification',       false, true],
+            [Notifications\TicketEscalated::class,         'escalated_ticket_notification', false, true],
+            [Notifications\TicketRatedNotification::class, 'ticket_rated_notification',     false, true],
+        ];
+    }
+
+    /**
+     * @test
+     * @dataProvider notifications
+     */
+    public function via_returns_the_expected_channels($class, $flag, $checksShouldBeNotified, $canUseSlack)
+    {
+        $notification = new $class(null, null);
+
+        $this->assertEquals(['mail'], $notification->via($this->notifiable()));
+        $this->assertEquals([$canUseSlack ? 'slack' : 'mail'], $notification->via($this->notifiable(['slack' => 'hook'])));
+        $this->assertEquals($checksShouldBeNotified ? [] : ['mail'], $notification->via($this->notifiable(['notify' => false])));
+        if ($flag) {
+            $this->assertEquals([], $notification->via($this->notifiable(['settings' => (object) [$flag => false]])));
+        }
+    }
+
+    private function notifiable($attributes = [])
+    {
+        return new class($attributes) {
+            public $slack;
+            public $notify = true;
+
+            public function __construct($attributes)
+            {
+                foreach ($attributes as $key => $value) {
+                    $this->$key = $value;
+                }
+            }
+
+            public function routeNotificationForSlack()
+            {
+                return $this->slack;
+            }
+
+            public function shouldBeNotified()
+            {
+                return $this->notify;
+            }
+        };
+    }
+}
```

</td>
</tr>
</table>

#### `tests/Unit/TicketCommentTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Unit;
+
+use App\Events\TicketCommented;
+use App\Events\TicketStatusUpdated;
+use App\Filters\TicketFilters;
+use App\Ticket;
+use App\User;
+use Illuminate\Foundation\Testing\RefreshDatabase;
+use Illuminate\Support\Facades\Event;
+use Illuminate\Support\Facades\Notification;
+use Tests\TestCase;
+
+class TicketCommentTest extends TestCase
+{
+    use RefreshDatabase;
+
+    protected function setUp(): void
+    {
+        parent::setUp();
+        Notification::fake();
+    }
+
+    /** @test */
+    public function a_comment_equal_to_the_agent_signature_is_not_saved_but_status_changes()
+    {
+        $user = factory(User::class)->create();
+        $user->settings()->create(['tickets_signature' => 'Regards']);
+        $ticket = factory(Ticket::class)->create();
+
+        $this->assertNull($ticket->addComment($user->fresh(), 'Regards', Ticket::STATUS_PENDING));
+
+        $this->assertCount(0, $ticket->comments);
+        $this->assertEquals(Ticket::STATUS_PENDING, $ticket->fresh()->status);
+        $this->assertEquals($user->id, $ticket->fresh()->user_id);
+    }
+
+    /** @test */
+    public function a_requester_comment_reopens_a_pending_ticket()
+    {
+        $ticket = factory(Ticket::class)->create(['status' => Ticket::STATUS_PENDING]);
+
+        $ticket->addComment(null, 'Any news?');
+
+        $this->assertEquals(Ticket::STATUS_OPEN, $ticket->fresh()->status);
+    }
+
+    /** @test */
+    public function a_requester_comment_keeps_a_new_ticket_new()
+    {
+        $ticket = factory(Ticket::class)->create();
+
+        $ticket->addComment(null, 'More info');
+
+        $this->assertEquals(Ticket::STATUS_NEW, $ticket->fresh()->status);
+    }
+
+    /** @test */
+    public function a_comment_stores_the_new_status_and_fires_events()
+    {
+        Event::fake([TicketCommented::class, TicketStatusUpdated::class]);
+        $user   = factory(User::class)->create();
+        $ticket = factory(Ticket::class)->create();
+
+        $comment = $ticket->addComment($user, 'Done', Ticket::STATUS_SOLVED);
+
+        $this->assertEquals(Ticket::STATUS_SOLVED, $comment->new_status);
+        $this->assertEquals($user->id, $comment->user_id);
+        Event::assertDispatched(TicketStatusUpdated::class, function ($e) {
+            return $e->previousStatus == Ticket::STATUS_NEW;
+        });
+        Event::assertDispatched(TicketCommented::class, function ($e) use ($comment) {
+            return $e->comment->id == $comment->id && $e->previousStatus == Ticket::STATUS_NEW;
+        });
+    }
+
+    /** @test */
+    public function ticket_events_record_the_authenticated_user()
+    {
+        $user   = factory(User::class)->create();
+        $ticket = factory(Ticket::class)->create();
+        $this->actingAs($user);
+
+        $ticket->updatePriority(Ticket::PRIORITY_HIGH);
+
+        $this->assertEquals($user->id, $ticket->events()->first()->user_id);
+        $this->assertEquals('Priority updated: high', $ticket->events()->first()->body);
+    }
+
+    /** @test */
+    public function ticket_filters_ignore_unknown_fields()
+    {
+        factory(Ticket::class)->create(['priority' => Ticket::PRIORITY_HIGH]);
+        factory(Ticket::class)->create(['priority' => Ticket::PRIORITY_LOW]);
+
+        $query = (new TicketFilters)->apply(Ticket::query(), ['priority' => Ticket::PRIORITY_HIGH, 'unknown' => 1]);
+
+        $this->assertCount(1, $query->get());
+    }
+}
```

</td>
</tr>
</table>

---

<a id="4003829"></a>

## 6. refactor: remove commented-out and dead code (Dead Code)

Commit `4003829`

#### `app/Http/Controllers/Api/ApiController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         try {
             return parent::callAction($method, $parameters);
         } catch (\Exception $e) {
-//            dd("Api exception debug message", $e->getMessage());
             return $this->respondError($e->getMessage().' in '.$e->getFile().':'.$e->getLine());
         }
     }
```

</td>
<td>

```diff
         try {
             return parent::callAction($method, $parameters);
         } catch (\Exception $e) {
             return $this->respondError($e->getMessage().' in '.$e->getFile().':'.$e->getLine());
         }
     }
```

</td>
</tr>
</table>

#### `app/Http/Controllers/TicketsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Http\Controllers;
 
-use App\Repositories\TicketsIndexQuery;
-use App\Repositories\TicketsRepository;
 use App\Ticket;
 use BadChoice\Thrust\Controllers\ThrustController;
 
```

</td>
<td>

```diff
 
 namespace App\Http\Controllers;
 
 use App\Ticket;
 use BadChoice\Thrust\Controllers\ThrustController;
 
```

</td>
</tr>
<tr>
<td>

```diff
         return (new ThrustController)->index('tickets');
     }
 
-    /*public function index(TicketsRepository $repository)
-    {
-        $ticketsQuery = TicketsIndexQuery::get($repository);
-        $ticketsQuery = $ticketsQuery->select('tickets.*')->latest('updated_at');
-
-        return view('tickets.index', ['tickets' => $ticketsQuery->paginate(25, ['tickets.user_id'])]);
-    }*/
-
     public function show(Ticket $ticket)
     {
         $this->authorize('view', $ticket);
```

</td>
<td>

```diff
         return (new ThrustController)->index('tickets');
     }
 
     public function show(Ticket $ticket)
     {
         $this->authorize('view', $ticket);
```

</td>
</tr>
</table>

#### `app/Http/Controllers/UsersController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     public function index()
     {
         return (new ThrustController)->index('agent');
-        // $users = User::with('teams')->paginate(25);
-        // return view('users.index', ['users' => $users]);
     }
 
     public function destroy(User $user)
```

</td>
<td>

```diff
     public function index()
     {
         return (new ThrustController)->index('agent');
     }
 
     public function destroy(User $user)
```

</td>
</tr>
</table>

#### `app/Http/Controllers/WebhookController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
             $newStatus       = $payload->issue->state;
             $comment         = $payload->comment->content->raw;
             $userDisplayName = $payload->comment->user->display_name ?? 'Unknown';
-//            dd($issueId, $repository, $newStatus, $comment);
         }
 
         $result = $this->findAndUpdateIdeas($issueId, $repository, $newStatus, "{$comment} (by {$userDisplayName})");
```

</td>
<td>

```diff
             $newStatus       = $payload->issue->state;
             $comment         = $payload->comment->content->raw;
             $userDisplayName = $payload->comment->user->display_name ?? 'Unknown';
         }
 
         $result = $this->findAndUpdateIdeas($issueId, $repository, $newStatus, "{$comment} (by {$userDisplayName})");
```

</td>
</tr>
</table>

#### `app/Notifications/BaseTicketSlackMessage.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     {
         $this->from('Revo Handesk')
              ->image('https://s3-us-west-2.amazonaws.com/slack-files2/avatars/2016-10-05/87744084501_d5ba60de0b67800dbdae_48.png');
-        //->to("@jordipuigdellivol");
 
         $this->overrideToIfChannelOrUser($notifable);
 
```

</td>
<td>

```diff
     {
         $this->from('Revo Handesk')
              ->image('https://s3-us-west-2.amazonaws.com/slack-files2/avatars/2016-10-05/87744084501_d5ba60de0b67800dbdae_48.png');
 
         $this->overrideToIfChannelOrUser($notifable);
 
```

</td>
</tr>
</table>

#### `app/Notifications/LeadAssigned.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         if (isset($notifiable->settings) && $notifiable->settings->lead_assigned_notification == false) {
             return [];
         }
-        //return ( method_exists($notifiable, 'routeNotificationForSlack' ) && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
         return ['mail'];
     }
 
```

</td>
<td>

```diff
         if (isset($notifiable->settings) && $notifiable->settings->lead_assigned_notification == false) {
             return [];
         }
         return ['mail'];
     }
 
```

</td>
</tr>
</table>

#### `app/Services/Bitbucket/Bitbucket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     public function parseResponse($response)
     {
         $response = json_decode($response->getContent());
-//        dd($response);
         if (isset($response->type) && $response->type == 'error') {
             throw new IssueTrackerException($response->error->message.':'.collect($response->error->fields)->map(function ($value, $key) {
                 return $key.' => '.$value;
```

</td>
<td>

```diff
     public function parseResponse($response)
     {
         $response = json_decode($response->getContent());
         if (isset($response->type) && $response->type == 'error') {
             throw new IssueTrackerException($response->error->message.':'.collect($response->error->fields)->map(function ($value, $key) {
                 return $key.' => '.$value;
```

</td>
</tr>
<tr>
<td>

```diff
 
     private function setAuth($class)
     {
-        //$issue->setCredentials($this->auth);
         $class->getClient()->setApiVersion('2.0')->addListener(
             new OAuth2Listener(static::$oauthParameters ?? [
                     'client_id'         => config('services.bitbucket.oauth.key'),
```

</td>
<td>

```diff
 
     private function setAuth($class)
     {
         $class->getClient()->setApiVersion('2.0')->addListener(
             new OAuth2Listener(static::$oauthParameters ?? [
                     'client_id'         => config('services.bitbucket.oauth.key'),
```

</td>
</tr>
</table>

#### `app/Services/Mentions.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         $mentions = array_map(function ($mention) {
             return str_replace('_', ' ', $mention);
         }, $mentions);
-        //return User::whereIn('name', $mentions)->get();
-        $query = User::whereRaw('lower(name) in ?', str_replace(']', ')', str_replace('[', '(', json_encode($mentions))));
-//        dd($query->toSql(), $query->getBindings());
-//        return $query->get();
         return User::whereIn('name', $mentions)->get();
     }
 }
```

</td>
<td>

```diff
         $mentions = array_map(function ($mention) {
             return str_replace('_', ' ', $mention);
         }, $mentions);
         return User::whereIn('name', $mentions)->get();
     }
 }
```

</td>
</tr>
</table>

#### `app/Ticket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         if (! $body) {
             return null;
         }
-        //if( ! $this->user && $user) { $this->user()->associate($user)->save(); }  //We don't want the notes to automatically assign the user
-        else {
-            $this->touch();
-        }
 
         return $this->comments()->create([
             'body'       => $body,
```

</td>
<td>

```diff
         if (! $body) {
             return null;
         }
+        // Notes don't auto-assign the ticket to their author.
+        $this->touch();
 
         return $this->comments()->create([
             'body'       => $body,
```

</td>
</tr>
</table>

#### `app/User.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
     public function settings()
     {
-        //return UserSettings::firstOrCreate(["user_id" => $this->id]);
         return $this->hasOne(UserSettings::class)->withDefault();
     }
 
```

</td>
<td>

```diff
 
     public function settings()
     {
         return $this->hasOne(UserSettings::class)->withDefault();
     }
 
```

</td>
</tr>
<tr>
<td>

```diff
     {
         return Ticket::join('memberships', 'tickets.team_id', '=', 'memberships.team_id')
                        ->where('memberships.user_id', $this->id)->select('tickets.*');
-        //return $this->belongsToMany(Ticket::class, "memberships", "team_id", "team_id");
-        //return $this->hasManyThrough(Ticket::class, Membership::class,"user_id","team_id")->with('requester','user','team');
     }
 
     public function teamsLeads()
```

</td>
<td>

```diff
     {
         return Ticket::join('memberships', 'tickets.team_id', '=', 'memberships.team_id')
                        ->where('memberships.user_id', $this->id)->select('tickets.*');
     }
 
     public function teamsLeads()
```

</td>
</tr>
</table>

---

<a id="edbd5a0"></a>

## 7. chore: stop tracking generated _ide_helper.php (Dead Code)

Commit `edbd5a0`

#### `_ide_helper.php`

_Generated file, diff omitted._

---

<a id="68ac681"></a>

## 8. chore: ignore generated IDE helper files (Dead Code)

Commit `68ac681`

#### `.gitignore`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 .env
 /schemaspy-output
 /.phpunit.result.cache
```

</td>
<td>

```diff
 .env
 /schemaspy-output
 /.phpunit.result.cache
+_ide_helper.php
+.phpstorm.meta.php
```

</td>
</tr>
</table>

---

<a id="bf36931"></a>

## 9. refactor: replace magic level and status numbers with symbolic constants (Magic Number)

Commit `bf36931`

#### `app/Http/Controllers/TicketsEscalateController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 {
     public function store(Ticket $ticket)
     {
-        $ticket->setLevel(1);
 
         return redirect()->route('tickets.index');
     }
 
     public function destroy(Ticket $ticket)
     {
-        $ticket->setLevel(0);
 
         return redirect()->route('tickets.index');
     }
```

</td>
<td>

```diff
 {
     public function store(Ticket $ticket)
     {
+        $ticket->setLevel(Ticket::LEVEL_ESCALATED);
 
         return redirect()->route('tickets.index');
     }
 
     public function destroy(Ticket $ticket)
     {
+        $ticket->setLevel(Ticket::LEVEL_NORMAL);
 
         return redirect()->route('tickets.index');
     }
```

</td>
</tr>
</table>

#### `app/Repositories/TicketsRepository.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     public function escalated()
     {
         if (auth()->user()->assistant) {
-            return Ticket::whereLevel(1)->where('status', '<', Ticket::STATUS_SOLVED);
         }
 
-        return Ticket::whereStatus(100);
     }
 
     public function assignedToMe()
```

</td>
<td>

```diff
     public function escalated()
     {
         if (auth()->user()->assistant) {
+            return Ticket::whereLevel(Ticket::LEVEL_ESCALATED)->where('status', '<', Ticket::STATUS_SOLVED);
         }
 
+        return Ticket::whereRaw('0 = 1'); // only assistants see escalated tickets
     }
 
     public function assignedToMe()
```

</td>
</tr>
</table>

#### `app/Ticket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     const PRIORITY_HIGH      = 3;
     const PRIORITY_BLOCKER   = 4;
 
     public static function createAndNotify($requester, $title, $body, $tags)
     {
         $requester = Requester::findOrCreate($requester['name'] ?? 'Unknown', $requester['email'] ?? null);
```

</td>
<td>

```diff
     const PRIORITY_HIGH      = 3;
     const PRIORITY_BLOCKER   = 4;
 
+    const LEVEL_NORMAL    = 0;
+    const LEVEL_ESCALATED = 1;
+
     public static function createAndNotify($requester, $title, $body, $tags)
     {
         $requester = Requester::findOrCreate($requester['name'] ?? 'Unknown', $requester['email'] ?? null);
```

</td>
</tr>
<tr>
<td>

```diff
     public function setLevel($level)
     {
         $this->update(['level' => $level]);
-        if ($level == 1) {
             TicketEvent::make($this, 'Escalated');
 
             return Assistant::notifyAll(new TicketEscalated($this));
```

</td>
<td>

```diff
     public function setLevel($level)
     {
         $this->update(['level' => $level]);
+        if ($level == static::LEVEL_ESCALATED) {
             TicketEvent::make($this, 'Escalated');
 
             return Assistant::notifyAll(new TicketEscalated($this));
```

</td>
</tr>
<tr>
<td>

```diff
 
     public function isEscalated()
     {
-        return $this->level == 1;
     }
 
     public function hasBeenReplied()
```

</td>
<td>

```diff
 
     public function isEscalated()
     {
+        return $this->level == static::LEVEL_ESCALATED;
     }
 
     public function hasBeenReplied()
```

</td>
</tr>
</table>

---

<a id="bee43dc"></a>

## 10. test: make idea event assertion order-independent (Test Smell)

Commit `bee43dc`

#### `tests/Feature/Back/Tickets/TicketIdeaTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         $this->assertEquals(Ticket::STATUS_SOLVED, $ticket->fresh()->status);
         $this->assertEquals(1, $ticket->fresh()->commentsAndNotes->count() );
         $this->assertStringContainsString("Notification | Ideas bucket", $ticket->fresh()->commentsAndNotes->first()->body);
-        $this->assertStringContainsString("Idea created #1", $ticket->fresh()->events->first()->body);
         $this->assertEquals(1, Idea::count());
         $this->assertEquals(Idea::first()->title, $ticket->title);
         $this->assertEquals(Idea::first()->body, $ticket->body);
```

</td>
<td>

```diff
         $this->assertEquals(Ticket::STATUS_SOLVED, $ticket->fresh()->status);
         $this->assertEquals(1, $ticket->fresh()->commentsAndNotes->count() );
         $this->assertStringContainsString("Notification | Ideas bucket", $ticket->fresh()->commentsAndNotes->first()->body);
+        $this->assertContains("Idea created #1", $ticket->fresh()->events->pluck('body'));
         $this->assertEquals(1, Idea::count());
         $this->assertEquals(Idea::first()->title, $ticket->title);
         $this->assertEquals(Idea::first()->body, $ticket->body);
```

</td>
</tr>
</table>

---

<a id="16e6fb3"></a>

## 11. test: make comment order assertions order-independent (Test Smell)

Commit `16e6fb3`

#### `tests/Feature/Api/AgentTicketsTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         ]);
 
         $this->assertCount(4, $ticket->fresh()->comments);
-        $this->assertEquals("hello baby", $ticket->fresh()->comments[3]->body);
-        $this->assertEquals(0, $ticket->fresh()->comments[3]->private);
     }
 
     /** @test */
```

</td>
<td>

```diff
         ]);
 
         $this->assertCount(4, $ticket->fresh()->comments);
+        $this->assertEquals(0, $ticket->fresh()->comments->firstWhere('body', 'hello baby')->private);
     }
 
     /** @test */
```

</td>
</tr>
<tr>
<td>

```diff
         ]);
 
         $this->assertCount(4, $ticket->fresh()->commentsAndNotes);
-        $this->assertEquals("hello baby", $ticket->fresh()->commentsAndNotes[3]->body);
-        $this->assertEquals(1, $ticket->fresh()->commentsAndNotes[3]->private);
     }
 }
```

</td>
<td>

```diff
         ]);
 
         $this->assertCount(4, $ticket->fresh()->commentsAndNotes);
+        $this->assertEquals(1, $ticket->fresh()->commentsAndNotes->firstWhere('body', 'hello baby')->private);
     }
 }
```

</td>
</tr>
</table>

#### `tests/Feature/Api/SimpleTicketTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         $response->assertJson   (["data" => ["id" => 2]]);
 
         $this->assertCount  (2, $ticket->comments);
-        $this->assertEquals ($ticket->comments[1]->body, "this is a comment");
 
         //TODO: assert notifications
     }
```

</td>
<td>

```diff
         $response->assertJson   (["data" => ["id" => 2]]);
 
         $this->assertCount  (2, $ticket->comments);
+        $this->assertContains("this is a comment", $ticket->comments->pluck('body'));
 
         //TODO: assert notifications
     }
```

</td>
</tr>
<tr>
<td>

```diff
         $response->assertJson   (["data" => ["id" => 2]]);
 
         $this->assertCount  (2, $ticket->comments);
-        $this->assertEquals ($ticket->comments[1]->body, " this is a comment ");
 
         //TODO: assert notifications
     }
```

</td>
<td>

```diff
         $response->assertJson   (["data" => ["id" => 2]]);
 
         $this->assertCount  (2, $ticket->comments);
+        $this->assertContains(" this is a comment ", $ticket->comments->pluck('body'));
 
         //TODO: assert notifications
     }
```

</td>
</tr>
</table>

#### `tests/Feature/Back/webhooks/BitbucketWebhookTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
         $response->assertStatus(Response::HTTP_OK);
         $this->assertCount(2, $ticket->fresh()->commentsAndNotes);
-        $this->assertEquals("Issue status updated to resolved: ", $ticket->commentsAndNotes[1]->body);
     }
 
      /** @test */
```

</td>
<td>

```diff
 
         $response->assertStatus(Response::HTTP_OK);
         $this->assertCount(2, $ticket->fresh()->commentsAndNotes);
+        $this->assertContains("Issue status updated to resolved: ", $ticket->fresh()->commentsAndNotes->pluck('body'));
     }
 
      /** @test */
```

</td>
</tr>
</table>

---

<a id="7804343"></a>

## 12. refactor: replace status and priority type codes with class constant maps (Magic Number)

Commit `7804343`

#### `app/Http/Controllers/Api/TeamTicketsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 namespace App\Http\Controllers\Api;
 
 use App\Team;
 
 class TeamTicketsController extends ApiController
 {
     public function index(Team $team)
     {
-        if (request('status') == 'solved') {
             $tickets = $team->solvedTickets();
-        } elseif (request('status') == 'closed') {
             $tickets = $team->closedTickets();
         } else {
             $tickets = $team->openTickets();
```

</td>
<td>

```diff
 namespace App\Http\Controllers\Api;
 
 use App\Team;
+use App\Ticket;
 
 class TeamTicketsController extends ApiController
 {
     public function index(Team $team)
     {
+        if (request('status') == Ticket::STATUS_NAMES[Ticket::STATUS_SOLVED]) {
             $tickets = $team->solvedTickets();
+        } elseif (request('status') == Ticket::STATUS_NAMES[Ticket::STATUS_CLOSED]) {
             $tickets = $team->closedTickets();
         } else {
             $tickets = $team->openTickets();
```

</td>
</tr>
</table>

#### `app/Http/Controllers/Api/TicketsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     public function index()
     {
         $requester = Requester::whereName(request('requester'))->orWhere('email', '=', request('requester'))->firstOrFail();
-        if (request('status') == 'solved') {
             $tickets = $requester->solvedTickets;
-        } elseif (request('status') == 'closed') {
             $tickets = $requester->closedTickets;
         } else {
             $tickets = $requester->openTickets;
```

</td>
<td>

```diff
     public function index()
     {
         $requester = Requester::whereName(request('requester'))->orWhere('email', '=', request('requester'))->firstOrFail();
+        if (request('status') == Ticket::STATUS_NAMES[Ticket::STATUS_SOLVED]) {
             $tickets = $requester->solvedTickets;
+        } elseif (request('status') == Ticket::STATUS_NAMES[Ticket::STATUS_CLOSED]) {
             $tickets = $requester->closedTickets;
         } else {
             $tickets = $requester->openTickets;
```

</td>
</tr>
</table>

#### `app/Idea.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     const STATUS_DECLINED = 6;
     const STATUS_MERGED   = 7;
 
     public static function createAndNotify($requester, $title, $body, $repository, $tags)
     {
         $requester = Requester::findOrCreate($requester['name'] ?? 'Unknown', $requester['email'] ?? null);
```

</td>
<td>

```diff
     const STATUS_DECLINED = 6;
     const STATUS_MERGED   = 7;
 
+    const STATUS_NAMES = [
+        self::STATUS_NEW      => 'new',
+        self::STATUS_OPEN     => 'open',
+        self::STATUS_ACCEPTED => 'accepted',
+        self::STATUS_RESOLVED => 'solved',
+        self::STATUS_CLOSED   => 'closed',
+        self::STATUS_MERGED   => 'merged',
+        self::STATUS_DECLINED => 'declined',
+    ];
+
     public static function createAndNotify($requester, $title, $body, $repository, $tags)
     {
         $requester = Requester::findOrCreate($requester['name'] ?? 'Unknown', $requester['email'] ?? null);
```

</td>
</tr>
<tr>
<td>

```diff
 
     public function statusName()
     {
-        switch ($this->status) {
-            case static::STATUS_NEW: return 'new';
-            case static::STATUS_OPEN: return 'open';
-            case static::STATUS_ACCEPTED: return 'accepted';
-            case static::STATUS_RESOLVED: return 'solved';
-            case static::STATUS_CLOSED: return 'closed';
-            case static::STATUS_MERGED: return 'merged';
-            case static::STATUS_DECLINED: return 'declined';
-        }
     }
 
     public function repositoryName()
```

</td>
<td>

```diff
 
     public function statusName()
     {
+        return static::STATUS_NAMES[$this->status] ?? null;
     }
 
     public function repositoryName()
```

</td>
</tr>
</table>

#### `app/Ticket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     const LEVEL_NORMAL    = 0;
     const LEVEL_ESCALATED = 1;
 
     public static function createAndNotify($requester, $title, $body, $tags)
     {
         $requester = Requester::findOrCreate($requester['name'] ?? 'Unknown', $requester['email'] ?? null);
```

</td>
<td>

```diff
     const LEVEL_NORMAL    = 0;
     const LEVEL_ESCALATED = 1;
 
+    const STATUS_NAMES = [
+        self::STATUS_NEW     => 'new',
+        self::STATUS_OPEN    => 'open',
+        self::STATUS_PENDING => 'pending',
+        self::STATUS_SOLVED  => 'solved',
+        self::STATUS_CLOSED  => 'closed',
+        self::STATUS_MERGED  => 'merged',
+        self::STATUS_SPAM    => 'spam',
+    ];
+
+    const PRIORITY_NAMES = [
+        self::PRIORITY_LOW     => 'low',
+        self::PRIORITY_NORMAL  => 'normal',
+        self::PRIORITY_HIGH    => 'high',
+        self::PRIORITY_BLOCKER => 'blocker',
+    ];
+
     public static function createAndNotify($requester, $title, $body, $tags)
     {
         $requester = Requester::findOrCreate($requester['name'] ?? 'Unknown', $requester['email'] ?? null);
```

</td>
</tr>
<tr>
<td>

```diff
 
     public static function statusNameFor($status)
     {
-        switch ($status) {
-            case static::STATUS_NEW: return 'new';
-            case static::STATUS_OPEN: return 'open';
-            case static::STATUS_PENDING: return 'pending';
-            case static::STATUS_SOLVED: return 'solved';
-            case static::STATUS_CLOSED: return 'closed';
-            case static::STATUS_MERGED: return 'merged';
-            case static::STATUS_SPAM: return 'spam';
-        }
     }
 
     public function statusName()
```

</td>
<td>

```diff
 
     public static function statusNameFor($status)
     {
+        return static::STATUS_NAMES[$status] ?? null;
     }
 
     public function statusName()
```

</td>
</tr>
<tr>
<td>

```diff
 
     public static function priorityNameFor($priority)
     {
-        switch ($priority) {
-            case static::PRIORITY_LOW: return 'low';
-            case static::PRIORITY_NORMAL: return 'normal';
-            case static::PRIORITY_HIGH: return 'high';
-            case static::PRIORITY_BLOCKER: return 'blocker';
-        }
     }
 
     public function priorityName()
```

</td>
<td>

```diff
 
     public static function priorityNameFor($priority)
     {
+        return static::PRIORITY_NAMES[$priority] ?? null;
     }
 
     public function priorityName()
```

</td>
</tr>
</table>

---

<a id="5a9fa7b"></a>

## 13. refactor: extract open and escalated query scopes (Magic Number)

Commit `5a9fa7b`

#### `app/Repositories/TicketsRepository.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     public function escalated()
     {
         if (auth()->user()->assistant) {
-            return Ticket::whereLevel(Ticket::LEVEL_ESCALATED)->where('status', '<', Ticket::STATUS_SOLVED);
         }
 
         return Ticket::whereRaw('0 = 1'); // only assistants see escalated tickets
```

</td>
<td>

```diff
     public function escalated()
     {
         if (auth()->user()->assistant) {
+            return Ticket::escalated()->open();
         }
 
         return Ticket::whereRaw('0 = 1'); // only assistants see escalated tickets
```

</td>
</tr>
<tr>
<td>

```diff
 
     public function assignedToMe()
     {
-        return auth()->user()->tickets()->where('status', '<', Ticket::STATUS_SOLVED);
     }
 
     public function unassigned()
     {
         if (auth()->user()->admin) {
-            return Ticket::whereNull('user_id')->where('status', '<', Ticket::STATUS_SOLVED);
         }
 
-        return auth()->user()->teamsTickets()->whereRaw('tickets.user_id is NULL')->where('status', '<', Ticket::STATUS_SOLVED);
     }
 
     public function all()
     {
         if (auth()->user()->admin) {
-            return Ticket::where('status', '<', Ticket::STATUS_SOLVED);
         }
 
-        return auth()->user()->teamsTickets()->where('status', '<', Ticket::STATUS_SOLVED);
     }
 
     public function recentlyUpdated()
```

</td>
<td>

```diff
 
     public function assignedToMe()
     {
+        return auth()->user()->tickets()->open();
     }
 
     public function unassigned()
     {
         if (auth()->user()->admin) {
+            return Ticket::whereNull('user_id')->open();
         }
 
+        return auth()->user()->teamsTickets()->whereRaw('tickets.user_id is NULL')->open();
     }
 
     public function all()
     {
         if (auth()->user()->admin) {
+            return Ticket::open();
         }
 
+        return auth()->user()->teamsTickets()->open();
     }
 
     public function recentlyUpdated()
```

</td>
</tr>
</table>

#### `app/Requester.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
     public function openTickets()
     {
-        return $this->tickets()->where('status', '<', Ticket::STATUS_SOLVED);
     }
 
     public function solvedTickets()
```

</td>
<td>

```diff
 
     public function openTickets()
     {
+        return $this->tickets()->open();
     }
 
     public function solvedTickets()
```

</td>
</tr>
</table>

#### `app/Team.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
     public function openTickets()
     {
-        return $this->tickets()->where('status', '<', Ticket::STATUS_SOLVED);
     }
 
     public function solvedTickets()
```

</td>
<td>

```diff
 
     public function openTickets()
     {
+        return $this->tickets()->open();
     }
 
     public function solvedTickets()
```

</td>
</tr>
</table>

#### `app/Ticket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         return $query->where('status', '<', self::STATUS_SOLVED);
     }
 
     public function scopeSolved($query)
     {
         return $query->where('status', '>=', self::STATUS_SOLVED);
```

</td>
<td>

```diff
         return $query->where('status', '<', self::STATUS_SOLVED);
     }
 
+    public function scopeEscalated($query)
+    {
+        return $query->where('level', self::LEVEL_ESCALATED);
+    }
+
     public function scopeSolved($query)
     {
         return $query->where('status', '>=', self::STATUS_SOLVED);
```

</td>
</tr>
</table>

---

<a id="170203a"></a>

## 14. refactor: extract BaseNotification superclass for notifications (Duplicate Code)

Commit `170203a`

#### `app/Notifications/BaseNotification.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App\Notifications;
+
+use Illuminate\Bus\Queueable;
+use Illuminate\Notifications\Notification;
+
+abstract class BaseNotification extends Notification
+{
+    use Queueable;
+}
```

</td>
</tr>
</table>

#### `app/Notifications/CommentMention.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 use App\Requester;
 use App\User;
-use Illuminate\Bus\Queueable;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class CommentMention extends Notification implements ShouldQueue
 {
-    use Queueable;
-
     public $ticket;
     public $comment;
 
```

</td>
<td>

```diff
 
 use App\Requester;
 use App\User;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
 
+class CommentMention extends BaseNotification implements ShouldQueue
 {
     public $ticket;
     public $comment;
 
```

</td>
</tr>
</table>

#### `app/Notifications/IdeaCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Bus\Queueable;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class IdeaCreated extends Notification implements ShouldQueue
 {
-    use Queueable;
-
     public $idea;
 
     public function __construct($idea)
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
 
+class IdeaCreated extends BaseNotification implements ShouldQueue
 {
     public $idea;
 
     public function __construct($idea)
```

</td>
</tr>
</table>

#### `app/Notifications/LeadAssigned.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Bus\Queueable;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class LeadAssigned extends Notification implements ShouldQueue
 {
-    use Queueable;
-
     public $lead;
 
     public function __construct($lead)
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
 
+class LeadAssigned extends BaseNotification implements ShouldQueue
 {
     public $lead;
 
     public function __construct($lead)
```

</td>
</tr>
</table>

#### `app/Notifications/LeadCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Bus\Queueable;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class LeadCreated extends Notification implements ShouldQueue
 {
-    use Queueable;
-
     public $lead;
 
     public function __construct($lead)
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
 
+class LeadCreated extends BaseNotification implements ShouldQueue
 {
     public $lead;
 
     public function __construct($lead)
```

</td>
</tr>
</table>

#### `app/Notifications/NewComment.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 use App\Requester;
 use App\User;
-use Illuminate\Bus\Queueable;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class NewComment extends Notification implements ShouldQueue
 {
-    use Queueable;
-
     public $ticket;
     public $comment;
 
```

</td>
<td>

```diff
 
 use App\Requester;
 use App\User;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
 
+class NewComment extends BaseNotification implements ShouldQueue
 {
     public $ticket;
     public $comment;
 
```

</td>
</tr>
</table>

#### `app/Notifications/RateTicket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Bus\Queueable;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class RateTicket extends Notification
 {
-    use Queueable;
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
 use Illuminate\Notifications\Messages\MailMessage;
 
+class RateTicket extends BaseNotification
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
</table>

#### `app/Notifications/TicketAssigned.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Bus\Queueable;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class TicketAssigned extends Notification implements ShouldQueue
 {
-    use Queueable;
-
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
 
+class TicketAssigned extends BaseNotification implements ShouldQueue
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
</table>

#### `app/Notifications/TicketCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Bus\Queueable;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class TicketCreated extends Notification implements ShouldQueue
 {
-    use Queueable;
-
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
 
+class TicketCreated extends BaseNotification implements ShouldQueue
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
</table>

#### `app/Notifications/TicketEscalated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Bus\Queueable;
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class TicketEscalated extends Notification implements ShouldQueue
 {
-    use Queueable;
-
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
 use Illuminate\Contracts\Queue\ShouldQueue;
 use Illuminate\Notifications\Messages\MailMessage;
 
+class TicketEscalated extends BaseNotification implements ShouldQueue
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
</table>

#### `app/Notifications/TicketRatedNotification.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Bus\Queueable;
 use Illuminate\Notifications\Messages\MailMessage;
-use Illuminate\Notifications\Notification;
 
-class TicketRatedNotification extends Notification
 {
-    use Queueable;
-
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
 use Illuminate\Notifications\Messages\MailMessage;
 
+class TicketRatedNotification extends BaseNotification
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
</table>

---

<a id="99035f6"></a>

## 15. refactor: pull up toArray into BaseNotification (Duplicate Code)

Commit `99035f6`

#### `app/Notifications/BaseNotification.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 abstract class BaseNotification extends Notification
 {
     use Queueable;
 }
```

</td>
<td>

```diff
 abstract class BaseNotification extends Notification
 {
     use Queueable;
+
+    public function toArray($notifiable)
+    {
+        return [];
+    }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/CommentMention.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
                                ->content(trans_choice('lead.status', 1).': '.__('ticket.'.$this->ticket->statusName())."\n\n".$this->comment->body);
                 });
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
                                ->content(trans_choice('lead.status', 1).': '.__('ticket.'.$this->ticket->statusName())."\n\n".$this->comment->body);
                 });
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/IdeaCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         return (new BaseTicketSlackMessage($this->idea, $notifiable))
                 ->content(__('notification.newIdeaCreated'));
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
         return (new BaseTicketSlackMessage($this->idea, $notifiable))
                 ->content(__('notification.newIdeaCreated'));
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/LeadAssigned.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
                         'lead'  => $this->lead,
                     ]);
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
                         'lead'  => $this->lead,
                     ]);
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/LeadCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
                         'lead'  => $this->lead,
                     ]);
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
                         'lead'  => $this->lead,
                     ]);
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/NewComment.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
                                ->content(trans_choice('lead.status', 1).': '.__('ticket.'.$this->ticket->statusName())."\n\n".$this->comment->body);
                 });
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
                                ->content(trans_choice('lead.status', 1).': '.__('ticket.'.$this->ticket->statusName())."\n\n".$this->comment->body);
                 });
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/RateTicket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
                 ]
             );
     }
-
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
                 ]
             );
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/TicketAssigned.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         return (new BaseTicketSlackMessage($this->ticket, $notifiable))
                 ->content(__('notification.ticketAssigned'));
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
         return (new BaseTicketSlackMessage($this->ticket, $notifiable))
                 ->content(__('notification.ticketAssigned'));
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/TicketCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         return (new BaseTicketSlackMessage($this->ticket, $notifiable))
                 ->content(__('notification.ticketCreated'));
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
         return (new BaseTicketSlackMessage($this->ticket, $notifiable))
                 ->content(__('notification.ticketCreated'));
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/TicketEscalated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         return (new BaseTicketSlackMessage($this->ticket, $notifiable))
                 ->content(__('notification.ticketEscalated'));
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
         return (new BaseTicketSlackMessage($this->ticket, $notifiable))
                 ->content(__('notification.ticketEscalated'));
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/TicketRatedNotification.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         return (new BaseTicketSlackMessage($this->ticket, $notifiable))
             ->content(__('notification.ticketRated').': '.$this->ticket->rating);
     }
-
-    /**
-     * Get the array representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function toArray($notifiable)
-    {
-        return [
-            //
-        ];
-    }
 }
```

</td>
<td>

```diff
         return (new BaseTicketSlackMessage($this->ticket, $notifiable))
             ->content(__('notification.ticketRated').': '.$this->ticket->rating);
     }
 }
```

</td>
</tr>
</table>

---

<a id="c558c58"></a>

## 16. refactor: parameterize notification channel selection in BaseNotification (Duplicate Code)

Commit `c558c58`

#### `app/Notifications/BaseNotification.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 {
     use Queueable;
 
     public function toArray($notifiable)
     {
         return [];
```

</td>
<td>

```diff
 {
     use Queueable;
 
+    protected $settingsFlag;
+    protected $checksShouldBeNotified = false;
+    protected $usesSlack = true;
+
+    public function via($notifiable)
+    {
+        if ($this->settingsFlag && isset($notifiable->settings) && $notifiable->settings->{$this->settingsFlag} == false) {
+            return [];
+        }
+        if ($this->checksShouldBeNotified && method_exists($notifiable, 'shouldBeNotified') && ! $notifiable->shouldBeNotified()) {
+            return [];
+        }
+
+        return ($this->usesSlack && method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
+    }
+
     public function toArray($notifiable)
     {
         return [];
```

</td>
</tr>
</table>

#### `app/Notifications/CommentMention.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class CommentMention extends BaseNotification implements ShouldQueue
 {
     public $ticket;
     public $comment;
 
```

</td>
<td>

```diff
 
 class CommentMention extends BaseNotification implements ShouldQueue
 {
+    protected $settingsFlag = 'mention_notification';
+
     public $ticket;
     public $comment;
 
```

</td>
</tr>
<tr>
<td>

```diff
         $this->comment = $comment;
     }
 
-    /**
-     * Get the notification's delivery channels.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->mention_notification == false) {
-            return [];
-        }
-
-        return (method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->comment = $comment;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

#### `app/Notifications/IdeaCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class IdeaCreated extends BaseNotification implements ShouldQueue
 {
     public $idea;
 
     public function __construct($idea)
```

</td>
<td>

```diff
 
 class IdeaCreated extends BaseNotification implements ShouldQueue
 {
+    protected $settingsFlag = 'new_idea_notification';
+    protected $checksShouldBeNotified = true;
+
     public $idea;
 
     public function __construct($idea)
```

</td>
</tr>
<tr>
<td>

```diff
         $this->idea = $idea;
     }
 
-    /**
-     * Get the notification's delivery channels.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->new_idea_notification == false) {
-            return [];
-        }
-        if (method_exists($notifiable, 'shouldBeNotified') && !$notifiable->shouldBeNotified() ){
-            return [];
-        }
-        return (method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->idea = $idea;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

#### `app/Notifications/LeadAssigned.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class LeadAssigned extends BaseNotification implements ShouldQueue
 {
     public $lead;
 
     public function __construct($lead)
```

</td>
<td>

```diff
 
 class LeadAssigned extends BaseNotification implements ShouldQueue
 {
+    protected $settingsFlag = 'lead_assigned_notification';
+    protected $usesSlack = false;
+
     public $lead;
 
     public function __construct($lead)
```

</td>
</tr>
<tr>
<td>

```diff
         $this->lead = $lead;
     }
 
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->lead_assigned_notification == false) {
-            return [];
-        }
-        return ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->lead = $lead;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

#### `app/Notifications/LeadCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class LeadCreated extends BaseNotification implements ShouldQueue
 {
     public $lead;
 
     public function __construct($lead)
```

</td>
<td>

```diff
 
 class LeadCreated extends BaseNotification implements ShouldQueue
 {
+    protected $settingsFlag = 'new_lead_notification';
+
     public $lead;
 
     public function __construct($lead)
```

</td>
</tr>
<tr>
<td>

```diff
         $this->lead = $lead;
     }
 
-    /**
-     * Get the notification's delivery channels.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->new_lead_notification == false) {
-            return [];
-        }
-
-        return (method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->lead = $lead;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

#### `app/Notifications/NewComment.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class NewComment extends BaseNotification implements ShouldQueue
 {
     public $ticket;
     public $comment;
 
```

</td>
<td>

```diff
 
 class NewComment extends BaseNotification implements ShouldQueue
 {
+    protected $settingsFlag = 'ticket_updated_notification';
+    protected $checksShouldBeNotified = true;
+
     public $ticket;
     public $comment;
 
```

</td>
</tr>
<tr>
<td>

```diff
         $this->comment = $comment;
     }
 
-    /**
-     * Get the notification's delivery channels.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->ticket_updated_notification == false) {
-            return [];
-        }
-        if (method_exists($notifiable, 'shouldBeNotified') && !$notifiable->shouldBeNotified() ){
-            return [];
-        }
-        return (method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->comment = $comment;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

#### `app/Notifications/RateTicket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class RateTicket extends BaseNotification
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 class RateTicket extends BaseNotification
 {
+    protected $checksShouldBeNotified = true;
+    protected $usesSlack = false;
+
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
<tr>
<td>

```diff
         $this->ticket = $ticket;
     }
 
-    public function via($notifiable)
-    {
-        if (method_exists($notifiable, 'shouldBeNotified') && !$notifiable->shouldBeNotified() ){
-            return [];
-        }
-        return ['mail'];
-    }
-
     public function toMail($notifiable)
     {
         return (new MailMessage)
```

</td>
<td>

```diff
         $this->ticket = $ticket;
     }
 
     public function toMail($notifiable)
     {
         return (new MailMessage)
```

</td>
</tr>
</table>

#### `app/Notifications/TicketAssigned.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class TicketAssigned extends BaseNotification implements ShouldQueue
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 class TicketAssigned extends BaseNotification implements ShouldQueue
 {
+    protected $settingsFlag = 'ticket_assigned_notification';
+
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
<tr>
<td>

```diff
         $this->ticket = $ticket;
     }
 
-    /**
-     * Get the notification's delivery channels.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->ticket_assigned_notification == false) {
-            return [];
-        }
-
-        return (method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->ticket = $ticket;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

#### `app/Notifications/TicketCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class TicketCreated extends BaseNotification implements ShouldQueue
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 class TicketCreated extends BaseNotification implements ShouldQueue
 {
+    protected $settingsFlag = 'new_ticket_notification';
+
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
<tr>
<td>

```diff
         $this->ticket = $ticket;
     }
 
-    /**
-     * Get the notification's delivery channels.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->new_ticket_notification == false) {
-            return [];
-        }
-
-        return (method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->ticket = $ticket;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

#### `app/Notifications/TicketEscalated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class TicketEscalated extends BaseNotification implements ShouldQueue
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 class TicketEscalated extends BaseNotification implements ShouldQueue
 {
+    protected $settingsFlag = 'escalated_ticket_notification';
+
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
<tr>
<td>

```diff
         $this->ticket = $ticket;
     }
 
-    /**
-     * Get the notification's delivery channels.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return array
-     */
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->escalated_ticket_notification == false) {
-            return [];
-        }
-
-        return (method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->ticket = $ticket;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

#### `app/Notifications/TicketRatedNotification.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class TicketRatedNotification extends BaseNotification
 {
     public $ticket;
 
     public function __construct($ticket)
```

</td>
<td>

```diff
 
 class TicketRatedNotification extends BaseNotification
 {
+    protected $settingsFlag = 'ticket_rated_notification';
+
     public $ticket;
 
     public function __construct($ticket)
```

</td>
</tr>
<tr>
<td>

```diff
         $this->ticket = $ticket;
     }
 
-    public function via($notifiable)
-    {
-        if (isset($notifiable->settings) && $notifiable->settings->ticket_rated_notification == false) {
-            return [];
-        }
-
-        return (method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
-    }
-
     /**
      * Get the mail representation of the notification.
      *
```

</td>
<td>

```diff
         $this->ticket = $ticket;
     }
 
     /**
      * Get the mail representation of the notification.
      *
```

</td>
</tr>
</table>

---

<a id="691c871"></a>

## 17. test: add characterization tests for ticket and comment notification messages (Test Smell)

Commit `691c871`

#### `tests/Unit/NotificationMessagesTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Unit;
+
+use App\Notifications\CommentMention;
+use App\Notifications\NewComment;
+use App\Notifications\TicketAssigned;
+use App\Notifications\TicketCreated;
+use App\Notifications\TicketEscalated;
+use App\Team;
+use App\Ticket;
+use App\User;
+use Illuminate\Foundation\Testing\RefreshDatabase;
+use Tests\TestCase;
+
+class NotificationMessagesTest extends TestCase
+{
+    use RefreshDatabase;
+
+    public function ticketNotifications()
+    {
+        return [
+            [TicketCreated::class,   'notification.newTicket',       'notification.newTicketCreated', 'notification.ticketCreated'],
+            [TicketAssigned::class,  'notification.ticketAssigned',  null,                            'notification.ticketAssigned'],
+            [TicketEscalated::class, 'notification.ticketEscalated', 'notification.ticketEscalated',  'notification.ticketEscalated'],
+        ];
+    }
+
+    /**
+     * @test
+     * @dataProvider ticketNotifications
+     */
+    public function ticket_notifications_build_mail_and_slack_messages($class, $subjectKey, $titleKey, $slackKey)
+    {
+        $ticket = factory(Ticket::class)->create();
+        $user   = factory(User::class)->create();
+
+        $mail = (new $class($ticket))->toMail($user);
+
+        $this->assertEquals(__($subjectKey).": #{$ticket->id}: {$ticket->title}", $mail->subject);
+        $this->assertEquals($titleKey ? __($titleKey) : __('notification.ticketAssignedTo').' '.$user->name, $mail->viewData['title']);
+        $this->assertEquals('emails.ticket', $mail->view);
+        $this->assertEquals(route('tickets.show', $ticket), $mail->viewData['url']);
+        $this->assertEquals([$ticket->requester->email, $ticket->requester->name], $mail->from);
+
+        $slack = (new $class($ticket))->toSlack($this->slackTeam());
+        $this->assertEquals(__($slackKey), $slack->content);
+        $this->assertCount(1, $slack->attachments);
+    }
+
+    private function slackTeam()
+    {
+        return factory(Team::class)->create(['slack_webhook_url' => 'https://hooks.slack.com/services/x']);
+    }
+
+    public function commentNotifications()
+    {
+        return [
+            [NewComment::class,     'notification.ticketUpdated'],
+            [CommentMention::class, 'notification.mention'],
+        ];
+    }
+
+    /**
+     * @test
+     * @dataProvider commentNotifications
+     */
+    public function comment_notifications_build_mail_and_slack_messages($class, $key)
+    {
+        $ticket  = factory(Ticket::class)->create();
+        $agent   = factory(User::class)->create();
+        $comment = $ticket->comments()->create(['body' => 'Hello', 'user_id' => $agent->id, 'new_status' => Ticket::STATUS_OPEN]);
+
+        $mail = (new $class($ticket, $comment))->toMail($agent);
+        $this->assertEquals(__($key).": #{$ticket->id}: {$ticket->title}", $mail->subject);
+        $this->assertEquals(__($key), $mail->viewData['title']);
+        $this->assertEquals(route('tickets.show', $ticket), $mail->viewData['url']);
+        $this->assertEquals([config('mail.fetch.username'), $agent->name], $mail->from);
+
+        $requesterMail = (new $class($ticket, $comment))->toMail($ticket->requester);
+        $this->assertEquals(route('requester.tickets.show', $ticket->public_token), $requesterMail->viewData['url']);
+
+        $slack = (new $class($ticket, $comment))->toSlack($this->slackTeam());
+        $this->assertEquals(__('notification.ticketUpdated'), $slack->content);
+        $this->assertCount(1, $slack->attachments);
+    }
+}
```

</td>
</tr>
</table>

---

<a id="cf68938"></a>

## 18. refactor: extract TicketNotification superclass for ticket notifications (Duplicate Code)

Commit `cf68938`

#### `app/Notifications/TicketAssigned.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Contracts\Queue\ShouldQueue;
-use Illuminate\Notifications\Messages\MailMessage;
-
-class TicketAssigned extends BaseNotification implements ShouldQueue
 {
     protected $settingsFlag = 'ticket_assigned_notification';
 
-    public $ticket;
-
-    public function __construct($ticket)
-    {
-        $this->ticket = $ticket;
-    }
-
-    /**
-     * Get the mail representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return \Illuminate\Notifications\Messages\MailMessage
-     */
-    public function toMail($notifiable)
-    {
-        $mail = (new MailMessage)
-            ->subject(__('notification.ticketAssigned').': #'.$this->ticket->id.': '.$this->ticket->title)
-            ->replyTo(config('mail.fetch.username'))
-            ->view('emails.ticket', [
-                    'title'  => __('notification.ticketAssignedTo').' '.$notifiable->name,
-                    'ticket' => $this->ticket,
-                    'url'    => route('tickets.show', $this->ticket),
-            ]
-        );
-        if ($this->ticket->requester->email) {
-            $mail->from($this->ticket->requester->email, $this->ticket->requester->name);
-        }
-
-        return $mail;
-    }
-
-    public function toSlack($notifiable)
     {
-        return (new BaseTicketSlackMessage($this->ticket, $notifiable))
-                ->content(__('notification.ticketAssigned'));
     }
 }
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
+class TicketAssigned extends TicketNotification
 {
     protected $settingsFlag = 'ticket_assigned_notification';
+    protected $subjectKey   = 'notification.ticketAssigned';
+    protected $slackKey     = 'notification.ticketAssigned';
 
+    protected function mailTitle($notifiable)
     {
+        return __('notification.ticketAssignedTo').' '.$notifiable->name;
     }
 }
```

</td>
</tr>
</table>

#### `app/Notifications/TicketCreated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Contracts\Queue\ShouldQueue;
-use Illuminate\Notifications\Messages\MailMessage;
-
-class TicketCreated extends BaseNotification implements ShouldQueue
 {
     protected $settingsFlag = 'new_ticket_notification';
-
-    public $ticket;
-
-    public function __construct($ticket)
-    {
-        $this->ticket = $ticket;
-    }
-
-    /**
-     * Get the mail representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return \Illuminate\Notifications\Messages\MailMessage
-     */
-    public function toMail($notifiable)
-    {
-        $mail = (new MailMessage)
-            ->subject(__('notification.newTicket').": #{$this->ticket->id}: {$this->ticket->title}")
-            ->replyTo(config('mail.fetch.username'))
-            ->view('emails.ticket', [
-                    'title'  => __('notification.newTicketCreated'),
-                    'ticket' => $this->ticket,
-                    'url'    => route('tickets.show', $this->ticket),
-                ]
-            );
-        if ($this->ticket->requester->email) {
-            $mail->from($this->ticket->requester->email, $this->ticket->requester->name);
-        }
-
-        return $mail;
-    }
-
-    public function toSlack($notifiable)
-    {
-        return (new BaseTicketSlackMessage($this->ticket, $notifiable))
-                ->content(__('notification.ticketCreated'));
-    }
 }
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
+class TicketCreated extends TicketNotification
 {
     protected $settingsFlag = 'new_ticket_notification';
+    protected $subjectKey   = 'notification.newTicket';
+    protected $titleKey     = 'notification.newTicketCreated';
+    protected $slackKey     = 'notification.ticketCreated';
 }
```

</td>
</tr>
</table>

#### `app/Notifications/TicketEscalated.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use Illuminate\Contracts\Queue\ShouldQueue;
-use Illuminate\Notifications\Messages\MailMessage;
-
-class TicketEscalated extends BaseNotification implements ShouldQueue
 {
     protected $settingsFlag = 'escalated_ticket_notification';
-
-    public $ticket;
-
-    public function __construct($ticket)
-    {
-        $this->ticket = $ticket;
-    }
-
-    /**
-     * Get the mail representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return \Illuminate\Notifications\Messages\MailMessage
-     */
-    public function toMail($notifiable)
-    {
-        $mail = (new MailMessage)
-            ->subject(__('notification.ticketEscalated').": #{$this->ticket->id}: {$this->ticket->title}")
-            ->replyTo(config('mail.fetch.username'))
-            ->view('emails.ticket', [
-                    'title'  => __('notification.ticketEscalated'),
-                    'ticket' => $this->ticket,
-                    'url'    => route('tickets.show', $this->ticket),
-                ]
-            );
-        if ($this->ticket->requester->email) {
-            $mail->from($this->ticket->requester->email, $this->ticket->requester->name);
-        }
-
-        return $mail;
-    }
-
-    public function toSlack($notifiable)
-    {
-        return (new BaseTicketSlackMessage($this->ticket, $notifiable))
-                ->content(__('notification.ticketEscalated'));
-    }
 }
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
+class TicketEscalated extends TicketNotification
 {
     protected $settingsFlag = 'escalated_ticket_notification';
+    protected $subjectKey   = 'notification.ticketEscalated';
+    protected $titleKey     = 'notification.ticketEscalated';
+    protected $slackKey     = 'notification.ticketEscalated';
 }
```

</td>
</tr>
</table>

#### `app/Notifications/TicketNotification.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App\Notifications;
+
+use Illuminate\Contracts\Queue\ShouldQueue;
+use Illuminate\Notifications\Messages\MailMessage;
+
+abstract class TicketNotification extends BaseNotification implements ShouldQueue
+{
+    public $ticket;
+
+    protected $subjectKey;
+    protected $titleKey;
+    protected $slackKey;
+
+    public function __construct($ticket)
+    {
+        $this->ticket = $ticket;
+    }
+
+    protected function mailTitle($notifiable)
+    {
+        return __($this->titleKey);
+    }
+
+    public function toMail($notifiable)
+    {
+        $mail = (new MailMessage)
+            ->subject(__($this->subjectKey).": #{$this->ticket->id}: {$this->ticket->title}")
+            ->replyTo(config('mail.fetch.username'))
+            ->view('emails.ticket', [
+                'title'  => $this->mailTitle($notifiable),
+                'ticket' => $this->ticket,
+                'url'    => route('tickets.show', $this->ticket),
+            ]);
+        if ($this->ticket->requester->email) {
+            $mail->from($this->ticket->requester->email, $this->ticket->requester->name);
+        }
+
+        return $mail;
+    }
+
+    public function toSlack($notifiable)
+    {
+        return (new BaseTicketSlackMessage($this->ticket, $notifiable))
+                ->content(__($this->slackKey));
+    }
+}
```

</td>
</tr>
</table>

---

<a id="5083935"></a>

## 19. refactor: extract CommentNotification superclass for comment notifications (Duplicate Code)

Commit `5083935`

#### `app/Notifications/CommentMention.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use App\Requester;
-use App\User;
-use Illuminate\Contracts\Queue\ShouldQueue;
-use Illuminate\Notifications\Messages\MailMessage;
-
-class CommentMention extends BaseNotification implements ShouldQueue
 {
     protected $settingsFlag = 'mention_notification';
-
-    public $ticket;
-    public $comment;
-
-    public function __construct($ticket, $comment)
-    {
-        $this->ticket  = $ticket;
-        $this->comment = $comment;
-    }
-
-    /**
-     * Get the mail representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return \Illuminate\Notifications\Messages\MailMessage
-     */
-    public function toMail($notifiable)
-    {
-        $mail = (new MailMessage)
-            ->subject(__('notification.mention').": #{$this->ticket->id}: {$this->ticket->title}")
-            ->replyTo(config('mail.fetch.username'))
-            ->view('emails.ticket', [
-                    'title'   => __('notification.mention'),
-                    'ticket'  => $this->ticket,
-                    'comment' => $this->comment,
-                    'url'     => $notifiable instanceof Requester ? route('requester.tickets.show', $this->ticket->public_token) : route('tickets.show', $this->ticket),
-                ]
-            );
-        if ($this->shouldUseAgentName()) {
-            $mail->from(config('mail.fetch.username'), $this->comment->author()->name);
-        }
-
-        return $mail;
-    }
-
-    private function shouldUseAgentName()
-    {
-        return $this->comment->author() instanceof User &&
-               $this->comment->author()->email;
-    }
-
-    public function toSlack($notifiable)
-    {
-        return (new BaseTicketSlackMessage(null, $notifiable))
-                ->content(__('notification.ticketUpdated'))
-                ->attachment(function ($attachment) {
-                    $attachment->title($this->ticket->requester->name.': '.$this->ticket->title, route('tickets.show', $this->ticket))
-                               ->content(trans_choice('lead.status', 1).': '.__('ticket.'.$this->ticket->statusName())."\n\n".$this->comment->body);
-                });
-    }
 }
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
+class CommentMention extends CommentNotification
 {
     protected $settingsFlag = 'mention_notification';
+    protected $titleKey     = 'notification.mention';
 }
```

</td>
</tr>
</table>

#### `app/Notifications/CommentNotification.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App\Notifications;
+
+use App\Requester;
+use App\User;
+use Illuminate\Contracts\Queue\ShouldQueue;
+use Illuminate\Notifications\Messages\MailMessage;
+
+abstract class CommentNotification extends BaseNotification implements ShouldQueue
+{
+    public $ticket;
+    public $comment;
+
+    protected $titleKey;
+
+    public function __construct($ticket, $comment)
+    {
+        $this->ticket  = $ticket;
+        $this->comment = $comment;
+    }
+
+    public function toMail($notifiable)
+    {
+        $mail = (new MailMessage)
+            ->subject(__($this->titleKey).": #{$this->ticket->id}: {$this->ticket->title}")
+            ->replyTo(config('mail.fetch.username'))
+            ->view('emails.ticket', [
+                'title'   => __($this->titleKey),
+                'ticket'  => $this->ticket,
+                'comment' => $this->comment,
+                'url'     => $notifiable instanceof Requester ? route('requester.tickets.show', $this->ticket->public_token) : route('tickets.show', $this->ticket),
+            ]);
+        if ($this->shouldUseAgentName()) {
+            $mail->from(config('mail.fetch.username'), $this->comment->author()->name);
+        }
+
+        return $mail;
+    }
+
+    private function shouldUseAgentName()
+    {
+        return $this->comment->author() instanceof User &&
+               $this->comment->author()->email;
+    }
+
+    public function toSlack($notifiable)
+    {
+        return (new BaseTicketSlackMessage(null, $notifiable))
+                ->content(__('notification.ticketUpdated'))
+                ->attachment(function ($attachment) {
+                    $attachment->title($this->ticket->requester->name.': '.$this->ticket->title, route('tickets.show', $this->ticket))
+                               ->content(trans_choice('lead.status', 1).': '.__('ticket.'.$this->ticket->statusName())."\n\n".$this->comment->body);
+                });
+    }
+}
```

</td>
</tr>
</table>

#### `app/Notifications/NewComment.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Notifications;
 
-use App\Requester;
-use App\User;
-use Illuminate\Contracts\Queue\ShouldQueue;
-use Illuminate\Notifications\Messages\MailMessage;
-
-class NewComment extends BaseNotification implements ShouldQueue
 {
-    protected $settingsFlag = 'ticket_updated_notification';
     protected $checksShouldBeNotified = true;
-
-    public $ticket;
-    public $comment;
-
-    public function __construct($ticket, $comment)
-    {
-        $this->ticket  = $ticket;
-        $this->comment = $comment;
-    }
-
-    /**
-     * Get the mail representation of the notification.
-     *
-     * @param  mixed  $notifiable
-     *
-     * @return \Illuminate\Notifications\Messages\MailMessage
-     */
-    public function toMail($notifiable)
-    {
-        $mail = (new MailMessage)
-            ->subject(__('notification.ticketUpdated').": #{$this->ticket->id}: {$this->ticket->title}")
-            ->replyTo(config('mail.fetch.username'))
-            ->view('emails.ticket', [
-                    'title'   => __('notification.ticketUpdated'),
-                    'ticket'  => $this->ticket,
-                    'comment' => $this->comment,
-                    'url'     => $notifiable instanceof Requester ? route('requester.tickets.show', $this->ticket->public_token) : route('tickets.show', $this->ticket),
-                ]
-            );
-        if ($this->shouldUseAgentName()) {
-            $mail->from(config('mail.fetch.username'), $this->comment->author()->name);
-        }
-
-        return $mail;
-    }
-
-    private function shouldUseAgentName()
-    {
-        return $this->comment->author() instanceof User &&
-               $this->comment->author()->email;
-    }
-
-    public function toSlack($notifiable)
-    {
-        return (new BaseTicketSlackMessage(null, $notifiable))
-                ->content(__('notification.ticketUpdated'))
-                ->attachment(function ($attachment) {
-                    $attachment->title($this->ticket->requester->name.': '.$this->ticket->title, route('tickets.show', $this->ticket))
-                               ->content(trans_choice('lead.status', 1).': '.__('ticket.'.$this->ticket->statusName())."\n\n".$this->comment->body);
-                });
-    }
 }
```

</td>
<td>

```diff
 
 namespace App\Notifications;
 
+class NewComment extends CommentNotification
 {
+    protected $settingsFlag           = 'ticket_updated_notification';
     protected $checksShouldBeNotified = true;
+    protected $titleKey               = 'notification.ticketUpdated';
 }
```

</td>
</tr>
</table>

---

<a id="03f0646"></a>

## 20. refactor: pull up tag attach and detach into TagsController (Duplicate Code)

Commit `03f0646`

#### `app/Http/Controllers/IdeaTagsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 use App\Idea;
 
-class IdeaTagsController extends Controller
 {
     public function store(Idea $idea)
     {
-        $idea->attachTags([request('tag')]);
-
-        return response()->json();
     }
 
     public function destroy(Idea $idea, $tag)
     {
-        $idea->detachTag($tag);
-
-        return response()->json();
     }
 }
```

</td>
<td>

```diff
 
 use App\Idea;
 
+class IdeaTagsController extends TagsController
 {
     public function store(Idea $idea)
     {
+        return $this->attachTag($idea);
     }
 
     public function destroy(Idea $idea, $tag)
     {
+        return $this->detachTag($idea, $tag);
     }
 }
```

</td>
</tr>
</table>

#### `app/Http/Controllers/LeadTagsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 use App\Lead;
 
-class LeadTagsController extends Controller
 {
     public function store(Lead $lead)
     {
-        $lead->attachTags([request('tag')]);
-
-        return response()->json();
     }
 
     public function destroy(Lead $lead, $tag)
     {
-        $lead->detachTag($tag);
-
-        return response()->json();
     }
 }
```

</td>
<td>

```diff
 
 use App\Lead;
 
+class LeadTagsController extends TagsController
 {
     public function store(Lead $lead)
     {
+        return $this->attachTag($lead);
     }
 
     public function destroy(Lead $lead, $tag)
     {
+        return $this->detachTag($lead, $tag);
     }
 }
```

</td>
</tr>
</table>

#### `app/Http/Controllers/TagsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App\Http\Controllers;
+
+abstract class TagsController extends Controller
+{
+    protected function attachTag($taggable)
+    {
+        $taggable->attachTags([request('tag')]);
+
+        return response()->json();
+    }
+
+    protected function detachTag($taggable, $tag)
+    {
+        $taggable->detachTag($tag);
+
+        return response()->json();
+    }
+}
```

</td>
</tr>
</table>

#### `app/Http/Controllers/TicketsTagsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 use App\Ticket;
 
-class TicketsTagsController extends Controller
 {
     public function store(Ticket $ticket)
     {
-        $ticket->attachTags([request('tag')]);
-
-        return response()->json();
     }
 
     public function destroy(Ticket $ticket, $tag)
     {
-        $ticket->detachTag($tag);
-
-        return response()->json();
     }
 }
```

</td>
<td>

```diff
 
 use App\Ticket;
 
+class TicketsTagsController extends TagsController
 {
     public function store(Ticket $ticket)
     {
+        return $this->attachTag($ticket);
     }
 
     public function destroy(Ticket $ticket, $tag)
     {
+        return $this->detachTag($ticket, $tag);
     }
 }
```

</td>
</tr>
</table>

---

<a id="221ad6b"></a>

## 21. refactor: introduce explicit user parameter for ticket events (Hidden Dependency)

Commit `221ad6b`

#### `app/Assignable.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         }
         $this->user()->associate($user)->save();
         $user->notify($this->getAssignedNotification());
-        TicketEvent::make($this, "Assigned to agent: {$user->name}");
     }
 
     public function assignToTeam($team)
```

</td>
<td>

```diff
         }
         $this->user()->associate($user)->save();
         $user->notify($this->getAssignedNotification());
+        TicketEvent::make($this, "Assigned to agent: {$user->name}", auth()->user());
     }
 
     public function assignToTeam($team)
```

</td>
</tr>
<tr>
<td>

```diff
         }
         $this->team()->associate($team)->save();
         $team->notify($this->getAssignedNotification());
-        TicketEvent::make($this, "Assigned to team: {$team->name}");
     }
 }
```

</td>
<td>

```diff
         }
         $this->team()->associate($team)->save();
         $team->notify($this->getAssignedNotification());
+        TicketEvent::make($this, "Assigned to team: {$team->name}", auth()->user());
     }
 }
```

</td>
</tr>
</table>

#### `app/Http/Controllers/TicketsIdeaController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     {
         $this->authorize('create-idea', $ticket);
         $this->validateItIsNotAnIdeaYet($ticket);
-        $idea = $ticket->createIdea();
 
         return redirect()->route('ideas.show', $idea);
     }
```

</td>
<td>

```diff
     {
         $this->authorize('create-idea', $ticket);
         $this->validateItIsNotAnIdeaYet($ticket);
+        $idea = $ticket->createIdea(auth()->user());
 
         return redirect()->route('ideas.show', $idea);
     }
```

</td>
</tr>
</table>

#### `app/Http/Controllers/TicketsIssueController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         $this->authorize('create-issue', $ticket);
         $this->validateSubjectAndSummary($ticket);
         $this->validateIssueNotAlreadyCreated($ticket);
-        $ticket->createIssue($issueCreator, request('repository'));
 
         return back();
     }
```

</td>
<td>

```diff
         $this->authorize('create-issue', $ticket);
         $this->validateSubjectAndSummary($ticket);
         $this->validateIssueNotAlreadyCreated($ticket);
+        $ticket->createIssue($issueCreator, request('repository'), auth()->user());
 
         return back();
     }
```

</td>
</tr>
</table>

#### `app/Rateable.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         }
 
         $this->update(['rating' => $rating]);
-        TicketEvent::make($this, 'Ticket rated with: '.$rating);
         tap(new TicketRatedNotification($this), function ($notification) {
             if ($this->user) {
                 $this->user->notify($notification);
```

</td>
<td>

```diff
         }
 
         $this->update(['rating' => $rating]);
+        TicketEvent::make($this, 'Ticket rated with: '.$rating, auth()->user());
         tap(new TicketRatedNotification($this), function ($notification) {
             if ($this->user) {
                 $this->user->notify($notification);
```

</td>
</tr>
</table>

#### `app/Ticket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     public function updateStatus($status)
     {
         $this->update(['status' => $status, 'updated_at' => Carbon::now()]);
-        TicketEvent::make($this, 'Status updated: '.$this->statusName());
         if ($status == Ticket::STATUS_SOLVED && ! $this->rating && config('handesk.sendRatingEmail')) {
             $this->requester->notify((new RateTicket($this))->delay(now()->addMinutes(60)));
         }
```

</td>
<td>

```diff
     public function updateStatus($status)
     {
         $this->update(['status' => $status, 'updated_at' => Carbon::now()]);
+        TicketEvent::make($this, 'Status updated: '.$this->statusName(), auth()->user());
         if ($status == Ticket::STATUS_SOLVED && ! $this->rating && config('handesk.sendRatingEmail')) {
             $this->requester->notify((new RateTicket($this))->delay(now()->addMinutes(60)));
         }
```

</td>
</tr>
<tr>
<td>

```diff
     public function updatePriority($priority)
     {
         $this->update(['priority' => $priority, 'updated_at' => Carbon::now()]);
-        TicketEvent::make($this, 'Priority updated: '.$this->priorityName());
     }
 
     public function setLevel($level)
     {
         $this->update(['level' => $level]);
         if ($level == static::LEVEL_ESCALATED) {
-            TicketEvent::make($this, 'Escalated');
 
             return Assistant::notifyAll(new TicketEscalated($this));
         }
-        TicketEvent::make($this, 'De-Escalated');
     }
 
     public function isEscalated()
```

</td>
<td>

```diff
     public function updatePriority($priority)
     {
         $this->update(['priority' => $priority, 'updated_at' => Carbon::now()]);
+        TicketEvent::make($this, 'Priority updated: '.$this->priorityName(), auth()->user());
     }
 
     public function setLevel($level)
     {
         $this->update(['level' => $level]);
         if ($level == static::LEVEL_ESCALATED) {
+            TicketEvent::make($this, 'Escalated', auth()->user());
 
             return Assistant::notifyAll(new TicketEscalated($this));
         }
+        TicketEvent::make($this, 'De-Escalated', auth()->user());
     }
 
     public function isEscalated()
```

</td>
</tr>
<tr>
<td>

```diff
     //========================================================
     // ISSUE
     //========================================================
-    public function createIssue(IssueCreator $issueCreator, $repository)
     {
         $repo  = explode('/', $repository);
         $issue = $issueCreator->createIssue(
```

</td>
<td>

```diff
     //========================================================
     // ISSUE
     //========================================================
+    public function createIssue(IssueCreator $issueCreator, $repository, $user)
     {
         $repo  = explode('/', $repository);
         $issue = $issueCreator->createIssue(
```

</td>
</tr>
<tr>
<td>

```diff
             'Issue from ticket: '.route('tickets.show', $this)."   \n\r".($this->summary ?? $this->body)
         );
         $issueUrl = "https://bitbucket.org/{$repository}/issues/{$issue->id}";
-        $this->addNote(auth()->user(), "Issue created {$issueUrl} with id #{$issue->id}");
-        TicketEvent::make($this, "Issue created #{$issue->id} at {$repository}");
 
         return $issue;
     }
```

</td>
<td>

```diff
             'Issue from ticket: '.route('tickets.show', $this)."   \n\r".($this->summary ?? $this->body)
         );
         $issueUrl = "https://bitbucket.org/{$repository}/issues/{$issue->id}";
+        $this->addNote($user, "Issue created {$issueUrl} with id #{$issue->id}");
+        TicketEvent::make($this, "Issue created #{$issue->id} at {$repository}", $user);
 
         return $issue;
     }
```

</td>
</tr>
<tr>
<td>

```diff
         return substr($issueNote->body, $start, $end - $start);
     }
 
-    public function createIdea()
     {
         $idea = Idea::create([
             'requester_id' => $this->requester_id,
             'title'        => $this->title,
             'body'         => $this->body,
         ])->attachTags(['ticket']);
-        TicketEvent::make($this, "Idea created #{$idea->id}");
         App::setLocale((new TicketLanguageDetector($this))->detect());
-        $this->addComment(auth()->user(), __('idea.fromTicket'), self::STATUS_SOLVED);
 
         return $idea;
     }
```

</td>
<td>

```diff
         return substr($issueNote->body, $start, $end - $start);
     }
 
+    public function createIdea($user)
     {
         $idea = Idea::create([
             'requester_id' => $this->requester_id,
             'title'        => $this->title,
             'body'         => $this->body,
         ])->attachTags(['ticket']);
+        TicketEvent::make($this, "Idea created #{$idea->id}", $user);
         App::setLocale((new TicketLanguageDetector($this))->detect());
+        $this->addComment($user, __('idea.fromTicket'), self::STATUS_SOLVED);
 
         return $idea;
     }
```

</td>
</tr>
</table>

#### `app/TicketEvent.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 class TicketEvent extends BaseModel
 {
-    public static function make($ticket, $description)
     {
         if ($ticket instanceof Ticket) {
             $ticket->events()->create([
-                'user_id' => auth()->user()->id ?? null,
                 'body'    => $description,
             ]);
         }
```

</td>
<td>

```diff
 
 class TicketEvent extends BaseModel
 {
+    public static function make($ticket, $description, $user)
     {
         if ($ticket instanceof Ticket) {
             $ticket->events()->create([
+                'user_id' => $user->id ?? null,
                 'body'    => $description,
             ]);
         }
```

</td>
</tr>
</table>

#### `tests/Feature/Back/Tickets/TicketEventsTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     public function creating_ticket_issue_creates_a_ticket_event(){
         $ticket = factory(Ticket::class)->create();
 
-        $ticket->createIssue( new FakeIssueCreator, 'fake/repo' );
 
         $this->assertCount(1, $ticket->fresh()->events);
         tap($ticket->fresh()->events->first(), function($event){
```

</td>
<td>

```diff
     public function creating_ticket_issue_creates_a_ticket_event(){
         $ticket = factory(Ticket::class)->create();
 
+        $ticket->createIssue( new FakeIssueCreator, 'fake/repo', $this->agent );
 
         $this->assertCount(1, $ticket->fresh()->events);
         tap($ticket->fresh()->events->first(), function($event){
```

</td>
</tr>
</table>

#### `tests/Feature/Back/webhooks/BitbucketWebhookTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
         $this->actingAs(factory(Admin::class)->create());
         $ticket = factory(Ticket::class)->create();
-        $ticket->createIssue(new FakeIssueCreator(929), "revo-pos/revo-app");
         $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
         $response = $this->post('webhook/bitbucket', $payload);
```

</td>
<td>

```diff
 
         $this->actingAs(factory(Admin::class)->create());
         $ticket = factory(Ticket::class)->create();
+        $ticket->createIssue(new FakeIssueCreator(929), "revo-pos/revo-app", auth()->user());
         $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
         $response = $this->post('webhook/bitbucket', $payload);
```

</td>
</tr>
<tr>
<td>

```diff
 
           $this->actingAs(factory(Admin::class)->create());
           $ticket = factory(Ticket::class)->create();
-          $ticket->createIssue(new FakeIssueCreator(929), "revo-pos/revo-app");
           $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
           $response = $this->post('webhook/bitbucket', $payload);
```

</td>
<td>

```diff
 
           $this->actingAs(factory(Admin::class)->create());
           $ticket = factory(Ticket::class)->create();
+          $ticket->createIssue(new FakeIssueCreator(929), "revo-pos/revo-app", auth()->user());
           $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
           $response = $this->post('webhook/bitbucket', $payload);
```

</td>
</tr>
<tr>
<td>

```diff
                 $payload = file_get_contents(base_path() . "/tests/Feature/Back/webhooks/null_content_webhook_payload.json");
                 $this->actingAs(factory(Admin::class)->create());
                 $ticket = factory(Ticket::class)->create();
-                $ticket->createIssue(new FakeIssueCreator(513), "revo-pos/revo-retail");
                 $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
                 $response = $this->call('POST','webhook/bitbucket', [], [], [], ["HTTP_Content-Type" => "application/json"], $payload);
```

</td>
<td>

```diff
                 $payload = file_get_contents(base_path() . "/tests/Feature/Back/webhooks/null_content_webhook_payload.json");
                 $this->actingAs(factory(Admin::class)->create());
                 $ticket = factory(Ticket::class)->create();
+                $ticket->createIssue(new FakeIssueCreator(513), "revo-pos/revo-retail", auth()->user());
                 $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
                 $response = $this->call('POST','webhook/bitbucket', [], [], [], ["HTTP_Content-Type" => "application/json"], $payload);
```

</td>
</tr>
</table>

#### `tests/Unit/TicketCommentTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 use App\Events\TicketStatusUpdated;
 use App\Filters\TicketFilters;
 use App\Ticket;
 use App\User;
 use Illuminate\Foundation\Testing\RefreshDatabase;
 use Illuminate\Support\Facades\Event;
```

</td>
<td>

```diff
 use App\Events\TicketStatusUpdated;
 use App\Filters\TicketFilters;
 use App\Ticket;
+use App\TicketEvent;
 use App\User;
 use Illuminate\Foundation\Testing\RefreshDatabase;
 use Illuminate\Support\Facades\Event;
```

</td>
</tr>
<tr>
<td>

```diff
         $this->assertEquals('Priority updated: high', $ticket->events()->first()->body);
     }
 
     /** @test */
     public function ticket_filters_ignore_unknown_fields()
     {
```

</td>
<td>

```diff
         $this->assertEquals('Priority updated: high', $ticket->events()->first()->body);
     }
 
+    /** @test */
+    public function ticket_events_can_be_recorded_for_an_explicit_user_without_authentication()
+    {
+        $user   = factory(User::class)->create();
+        $ticket = factory(Ticket::class)->create();
+
+        TicketEvent::make($ticket, 'Imported', $user);
+
+        $this->assertEquals($user->id, $ticket->events()->first()->user_id);
+    }
+
     /** @test */
     public function ticket_filters_ignore_unknown_fields()
     {
```

</td>
</tr>
</table>

---

<a id="c5679e7"></a>

## 22. refactor: replace schema introspection with explicit filterable columns (Hidden Dependency)

Commit `c5679e7`

#### `app/Filters/TicketFilters.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Filters;
 
-use Schema;
-
 class TicketFilters
 {
     public function apply($query, $filters)
     {
-        $availableFields = Schema::getColumnListing('tickets');
-
-        collect($filters)->filter(function ($value, $filter) use ($availableFields) {
-            return in_array($filter, $availableFields);
         })->each(function ($value, $filter) use (&$query) {
             $query = $query->where($filter, $value);
         });
```

</td>
<td>

```diff
 
 namespace App\Filters;
 
 class TicketFilters
 {
+    // Must mirror the tickets table columns; update when a migration adds one.
+    protected $filterable = [
+        'id', 'title', 'body', 'public_token', 'requester_id', 'team_id', 'user_id',
+        'status', 'priority', 'level', 'created_at', 'updated_at', 'deleted_at',
+        'rating', 'ticket_type_id', 'subject', 'summary', 'uuid',
+    ];
+
     public function apply($query, $filters)
     {
+        collect($filters)->filter(function ($value, $filter) {
+            return in_array($filter, $this->filterable);
         })->each(function ($value, $filter) use (&$query) {
             $query = $query->where($filter, $value);
         });
```

</td>
</tr>
</table>

---

<a id="32d1b79"></a>

## 23. refactor: extract comment validation and creation methods from addComment (God Class)

Commit `32d1b79`

#### `app/Ticket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         $previousStatus = $this->updateStatusFromComment($user, $newStatus);
         $this->associateUserIfNecessary($user);
 
-        if (! $body || ($user && $body === $user->settings->tickets_signature)) {
             return null;
         }
 
         $comment = $this->comments()->create([
             'body'       => $body,
             'user_id'    => $user ? $user->id : null,
```

</td>
<td>

```diff
         $previousStatus = $this->updateStatusFromComment($user, $newStatus);
         $this->associateUserIfNecessary($user);
 
+        if ($this->isEmptyComment($user, $body)) {
             return null;
         }
 
+        return $this->createPublicComment($user, $body, $newStatus, $previousStatus);
+    }
+
+    private function isEmptyComment($user, $body)
+    {
+        return ! $body || ($user && $body === $user->settings->tickets_signature);
+    }
+
+    private function createPublicComment($user, $body, $newStatus, $previousStatus)
+    {
         $comment = $this->comments()->create([
             'body'       => $body,
             'user_id'    => $user ? $user->id : null,
```

</td>
</tr>
</table>

---

<a id="4a3f85f"></a>

## 24. refactor: extract TicketIssue class from Ticket (God Class)

Commit `4a3f85f`

#### `app/Http/Controllers/TicketsIssueController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         $this->authorize('create-issue', $ticket);
         $this->validateSubjectAndSummary($ticket);
         $this->validateIssueNotAlreadyCreated($ticket);
-        $ticket->createIssue($issueCreator, request('repository'), auth()->user());
 
         return back();
     }
```

</td>
<td>

```diff
         $this->authorize('create-issue', $ticket);
         $this->validateSubjectAndSummary($ticket);
         $this->validateIssueNotAlreadyCreated($ticket);
+        $ticket->issue()->create($issueCreator, request('repository'), auth()->user());
 
         return back();
     }
```

</td>
</tr>
<tr>
<td>

```diff
 
     private function validateIssueNotAlreadyCreated($ticket)
     {
-        if ($ticket->getIssueId()) {
             throw new \Exception('Issue already created');
         }
     }
```

</td>
<td>

```diff
 
     private function validateIssueNotAlreadyCreated($ticket)
     {
+        if ($ticket->issue()->id()) {
             throw new \Exception('Issue already created');
         }
     }
```

</td>
</tr>
</table>

#### `app/Listeners/UpdateIssueWithTicketStatus.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 {
     public function handle(TicketStatusUpdated $event)
     {
-        $issueId = $event->ticket->getIssueId();
         if (! $issueId) {
             return;
         }
         if ($event->ticket->status < Ticket::STATUS_SOLVED) {
             return;
         }
-        $note = $event->ticket->findIssueNote();
 
         $start      = strpos($note->body, '.org');
         $end        = strpos($note->body, '/issues');
```

</td>
<td>

```diff
 {
     public function handle(TicketStatusUpdated $event)
     {
+        $issueId = $event->ticket->issue()->id();
         if (! $issueId) {
             return;
         }
         if ($event->ticket->status < Ticket::STATUS_SOLVED) {
             return;
         }
+        $note = $event->ticket->issue()->note();
 
         $start      = strpos($note->body, '.org');
         $end        = strpos($note->body, '/issues');
```

</td>
</tr>
</table>

#### `app/Ticket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 use App\Notifications\TicketAssigned;
 use App\Notifications\TicketCreated;
 use App\Notifications\TicketEscalated;
-use App\Services\IssueCreator;
 use App\Services\TicketLanguageDetector;
 use Carbon\Carbon;
 use Illuminate\Database\Eloquent\SoftDeletes;
```

</td>
<td>

```diff
 use App\Notifications\TicketAssigned;
 use App\Notifications\TicketCreated;
 use App\Notifications\TicketEscalated;
 use App\Services\TicketLanguageDetector;
 use Carbon\Carbon;
 use Illuminate\Database\Eloquent\SoftDeletes;
```

</td>
</tr>
<tr>
<td>

```diff
         return $this->requester->name;
     }
 
-    //========================================================
-    // ISSUE
-    //========================================================
-    public function createIssue(IssueCreator $issueCreator, $repository, $user)
     {
-        $repo  = explode('/', $repository);
-        $issue = $issueCreator->createIssue(
-            $repo[0],
-            $repo[1],
-            $this->subject ?? $this->title,
-            'Issue from ticket: '.route('tickets.show', $this)."   \n\r".($this->summary ?? $this->body)
-        );
-        $issueUrl = "https://bitbucket.org/{$repository}/issues/{$issue->id}";
-        $this->addNote($user, "Issue created {$issueUrl} with id #{$issue->id}");
-        TicketEvent::make($this, "Issue created #{$issue->id} at {$repository}", $user);
-
-        return $issue;
-    }
-
-    public function findIssueNote()
-    {
-        return $this->commentsAndNotes->first(function ($comment) {
-            return Str::startsWith($comment->body, 'Issue created');
-        });
-    }
-
-    public function getIssueId()
-    {
-        $issueNote = $this->findIssueNote();
-        if (! $issueNote) {
-            return null;
-        }
-
-        return substr($issueNote->body, strpos($issueNote->body, '#') + 1);
-    }
-
-    public function issueUrl()
-    {
-        $issueNote = $this->findIssueNote();
-        if (! $issueNote) {
-            return null;
-        }
-        $start  = strpos($issueNote->body, 'https://');
-        $end    = strpos($issueNote->body, 'with id');
-
-        return substr($issueNote->body, $start, $end - $start);
     }
 
     public function createIdea($user)
```

</td>
<td>

```diff
         return $this->requester->name;
     }
 
+    public function issue()
     {
+        return new TicketIssue($this);
     }
 
     public function createIdea($user)
```

</td>
</tr>
</table>

#### `app/TicketIssue.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App;
+
+use App\Services\IssueCreator;
+use Illuminate\Support\Str;
+
+class TicketIssue
+{
+    protected $ticket;
+
+    public function __construct(Ticket $ticket)
+    {
+        $this->ticket = $ticket;
+    }
+
+    public function create(IssueCreator $issueCreator, $repository, $user)
+    {
+        $repo  = explode('/', $repository);
+        $issue = $issueCreator->createIssue(
+            $repo[0],
+            $repo[1],
+            $this->ticket->subject ?? $this->ticket->title,
+            'Issue from ticket: '.route('tickets.show', $this->ticket)."   \n\r".($this->ticket->summary ?? $this->ticket->body)
+        );
+        $issueUrl = "https://bitbucket.org/{$repository}/issues/{$issue->id}";
+        $this->ticket->addNote($user, "Issue created {$issueUrl} with id #{$issue->id}");
+        TicketEvent::make($this->ticket, "Issue created #{$issue->id} at {$repository}", $user);
+
+        return $issue;
+    }
+
+    public function note()
+    {
+        return $this->ticket->commentsAndNotes->first(function ($comment) {
+            return Str::startsWith($comment->body, 'Issue created');
+        });
+    }
+
+    public function id()
+    {
+        $issueNote = $this->note();
+        if (! $issueNote) {
+            return null;
+        }
+
+        return substr($issueNote->body, strpos($issueNote->body, '#') + 1);
+    }
+
+    public function url()
+    {
+        $issueNote = $this->note();
+        if (! $issueNote) {
+            return null;
+        }
+        $start = strpos($issueNote->body, 'https://');
+        $end   = strpos($issueNote->body, 'with id');
+
+        return substr($issueNote->body, $start, $end - $start);
+    }
+}
```

</td>
</tr>
</table>

#### `resources/views/components/ticket/actions.blade.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     @if($ticket->status == App\Ticket::STATUS_SOLVED)
-        @if($ticket->getIssueId())
             <div class="float-right" style="margin-top:-20px; margin-right:60px;">
                 @include('components.ticket.issue')
             </div>
```

</td>
<td>

```diff
     @if($ticket->status == App\Ticket::STATUS_SOLVED)
+        @if($ticket->issue()->id())
             <div class="float-right" style="margin-top:-20px; margin-right:60px;">
                 @include('components.ticket.issue')
             </div>
```

</td>
</tr>
</table>

#### `resources/views/components/ticket/issue.blade.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 @if( config('issues.driver') && count( config('issues.repositories')) > 0)
     @if(auth()->user()->assistant || auth()->user()->admin)
-        @if($ticket->getIssueId())
             <div class="float-right mt-1 mr4 ml-3">
-                <a class="button fs2 secondary" href="{{$ticket->issueUrl()}}" target="_blank"> @icon(bug) {{ __('ticket.seeIssue') }}</a>
             </div>
         @else
             @if($ticket->subject && $ticket->summary)
```

</td>
<td>

```diff
 @if( config('issues.driver') && count( config('issues.repositories')) > 0)
     @if(auth()->user()->assistant || auth()->user()->admin)
+        @if($ticket->issue()->id())
             <div class="float-right mt-1 mr4 ml-3">
+                <a class="button fs2 secondary" href="{{$ticket->issue()->url()}}" target="_blank"> @icon(bug) {{ __('ticket.seeIssue') }}</a>
             </div>
         @else
             @if($ticket->subject && $ticket->summary)
```

</td>
</tr>
</table>

#### `resources/views/components/ticket/status.blade.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 <span class="label ticket-priority-{{ $ticket->priorityName() }}">{{ link_to_route('tickets.index', \Illuminate\Support\Str::limit(__('ticket.' . $ticket->priorityName()), 1, ''), ["priority" => $ticket->priority]) }}</span>&nbsp;
 <span class="label" style="background-color:{{$ticket->type->color ?? "white"}}"> {{ $ticket->type ? strtoupper(\Illuminate\Support\Str::limit($ticket->type->name, 1, '')) : "--" }}</span> &nbsp;
 @if ($ticket->isEscalated()) @icon(flag) @endif
-@if ($ticket->getIssueId()) @icon(bug) @endif
```

</td>
<td>

```diff
 <span class="label ticket-priority-{{ $ticket->priorityName() }}">{{ link_to_route('tickets.index', \Illuminate\Support\Str::limit(__('ticket.' . $ticket->priorityName()), 1, ''), ["priority" => $ticket->priority]) }}</span>&nbsp;
 <span class="label" style="background-color:{{$ticket->type->color ?? "white"}}"> {{ $ticket->type ? strtoupper(\Illuminate\Support\Str::limit($ticket->type->name, 1, '')) : "--" }}</span> &nbsp;
 @if ($ticket->isEscalated()) @icon(flag) @endif
+@if ($ticket->issue()->id()) @icon(bug) @endif
```

</td>
</tr>
</table>

#### `tests/Feature/Back/Tickets/TicketEventsTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
     public function creating_ticket_issue_creates_a_ticket_event(){
         $ticket = factory(Ticket::class)->create();
 
-        $ticket->createIssue( new FakeIssueCreator, 'fake/repo', $this->agent );
 
         $this->assertCount(1, $ticket->fresh()->events);
         tap($ticket->fresh()->events->first(), function($event){
```

</td>
<td>

```diff
     public function creating_ticket_issue_creates_a_ticket_event(){
         $ticket = factory(Ticket::class)->create();
 
+        $ticket->issue()->create( new FakeIssueCreator, 'fake/repo', $this->agent );
 
         $this->assertCount(1, $ticket->fresh()->events);
         tap($ticket->fresh()->events->first(), function($event){
```

</td>
</tr>
</table>

#### `tests/Feature/Back/webhooks/BitbucketWebhookTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
         $this->actingAs(factory(Admin::class)->create());
         $ticket = factory(Ticket::class)->create();
-        $ticket->createIssue(new FakeIssueCreator(929), "revo-pos/revo-app", auth()->user());
         $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
         $response = $this->post('webhook/bitbucket', $payload);
```

</td>
<td>

```diff
 
         $this->actingAs(factory(Admin::class)->create());
         $ticket = factory(Ticket::class)->create();
+        $ticket->issue()->create(new FakeIssueCreator(929), "revo-pos/revo-app", auth()->user());
         $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
         $response = $this->post('webhook/bitbucket', $payload);
```

</td>
</tr>
<tr>
<td>

```diff
 
           $this->actingAs(factory(Admin::class)->create());
           $ticket = factory(Ticket::class)->create();
-          $ticket->createIssue(new FakeIssueCreator(929), "revo-pos/revo-app", auth()->user());
           $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
           $response = $this->post('webhook/bitbucket', $payload);
```

</td>
<td>

```diff
 
           $this->actingAs(factory(Admin::class)->create());
           $ticket = factory(Ticket::class)->create();
+          $ticket->issue()->create(new FakeIssueCreator(929), "revo-pos/revo-app", auth()->user());
           $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
           $response = $this->post('webhook/bitbucket', $payload);
```

</td>
</tr>
<tr>
<td>

```diff
                 $payload = file_get_contents(base_path() . "/tests/Feature/Back/webhooks/null_content_webhook_payload.json");
                 $this->actingAs(factory(Admin::class)->create());
                 $ticket = factory(Ticket::class)->create();
-                $ticket->createIssue(new FakeIssueCreator(513), "revo-pos/revo-retail", auth()->user());
                 $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
                 $response = $this->call('POST','webhook/bitbucket', [], [], [], ["HTTP_Content-Type" => "application/json"], $payload);
```

</td>
<td>

```diff
                 $payload = file_get_contents(base_path() . "/tests/Feature/Back/webhooks/null_content_webhook_payload.json");
                 $this->actingAs(factory(Admin::class)->create());
                 $ticket = factory(Ticket::class)->create();
+                $ticket->issue()->create(new FakeIssueCreator(513), "revo-pos/revo-retail", auth()->user());
                 $this->assertCount(1, $ticket->fresh()->commentsAndNotes);
 
                 $response = $this->call('POST','webhook/bitbucket', [], [], [], ["HTTP_Content-Type" => "application/json"], $payload);
```

</td>
</tr>
</table>

---

<a id="ca44912"></a>

## 25. refactor: move idea creation from Ticket to Idea::createFromTicket (God Class)

Commit `ca44912`

#### `app/Http/Controllers/TicketsIdeaController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Http\Controllers;
 
 use App\Ticket;
 
 class TicketsIdeaController extends Controller
```

</td>
<td>

```diff
 
 namespace App\Http\Controllers;
 
+use App\Idea;
 use App\Ticket;
 
 class TicketsIdeaController extends Controller
```

</td>
</tr>
<tr>
<td>

```diff
     {
         $this->authorize('create-idea', $ticket);
         $this->validateItIsNotAnIdeaYet($ticket);
-        $idea = $ticket->createIdea(auth()->user());
 
         return redirect()->route('ideas.show', $idea);
     }
```

</td>
<td>

```diff
     {
         $this->authorize('create-idea', $ticket);
         $this->validateItIsNotAnIdeaYet($ticket);
+        $idea = Idea::createFromTicket($ticket, auth()->user());
 
         return redirect()->route('ideas.show', $idea);
     }
```

</td>
</tr>
</table>

#### `app/Idea.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 use App\Authenticatable\Admin;
 use App\Notifications\IdeaCreated;
 use App\Services\IssueCreator;
 use Illuminate\Database\Eloquent\SoftDeletes;
 
 class Idea extends BaseModel
```

</td>
<td>

```diff
 use App\Authenticatable\Admin;
 use App\Notifications\IdeaCreated;
 use App\Services\IssueCreator;
+use App\Services\TicketLanguageDetector;
+use Illuminate\Support\Facades\App;
 use Illuminate\Database\Eloquent\SoftDeletes;
 
 class Idea extends BaseModel
```

</td>
</tr>
<tr>
<td>

```diff
         self::STATUS_DECLINED => 'declined',
     ];
 
     public static function createAndNotify($requester, $title, $body, $repository, $tags)
     {
         $requester = Requester::findOrCreate($requester['name'] ?? 'Unknown', $requester['email'] ?? null);
```

</td>
<td>

```diff
         self::STATUS_DECLINED => 'declined',
     ];
 
+    public static function createFromTicket(Ticket $ticket, $user)
+    {
+        $idea = static::create([
+            'requester_id' => $ticket->requester_id,
+            'title'        => $ticket->title,
+            'body'         => $ticket->body,
+        ])->attachTags(['ticket']);
+        TicketEvent::make($ticket, "Idea created #{$idea->id}", $user);
+        App::setLocale((new TicketLanguageDetector($ticket))->detect());
+        $ticket->addComment($user, __('idea.fromTicket'), Ticket::STATUS_SOLVED);
+
+        return $idea;
+    }
+
     public static function createAndNotify($requester, $title, $body, $repository, $tags)
     {
         $requester = Requester::findOrCreate($requester['name'] ?? 'Unknown', $requester['email'] ?? null);
```

</td>
</tr>
</table>

#### `app/Ticket.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 use App\Notifications\TicketAssigned;
 use App\Notifications\TicketCreated;
 use App\Notifications\TicketEscalated;
-use App\Services\TicketLanguageDetector;
 use Carbon\Carbon;
 use Illuminate\Database\Eloquent\SoftDeletes;
-use Illuminate\Support\Facades\App;
 use Illuminate\Support\Str;
 
 class Ticket extends BaseModelWithUuid
```

</td>
<td>

```diff
 use App\Notifications\TicketAssigned;
 use App\Notifications\TicketCreated;
 use App\Notifications\TicketEscalated;
 use Carbon\Carbon;
 use Illuminate\Database\Eloquent\SoftDeletes;
 use Illuminate\Support\Str;
 
 class Ticket extends BaseModelWithUuid
```

</td>
</tr>
<tr>
<td>

```diff
         return new TicketIssue($this);
     }
 
-    public function createIdea($user)
-    {
-        $idea = Idea::create([
-            'requester_id' => $this->requester_id,
-            'title'        => $this->title,
-            'body'         => $this->body,
-        ])->attachTags(['ticket']);
-        TicketEvent::make($this, "Idea created #{$idea->id}", $user);
-        App::setLocale((new TicketLanguageDetector($this))->detect());
-        $this->addComment($user, __('idea.fromTicket'), self::STATUS_SOLVED);
-
-        return $idea;
-    }
-
     public function getIdeaId()
     {
         $issueEvent = $this->events()->where('body', 'like', '%Idea created%')->first();
```

</td>
<td>

```diff
         return new TicketIssue($this);
     }
 
     public function getIdeaId()
     {
         $issueEvent = $this->events()->where('body', 'like', '%Idea created%')->first();
```

</td>
</tr>
</table>

---

<a id="7d14ede"></a>

## 26. test: add characterization tests for ticket and idea form validation (Test Smell)

Commit `7d14ede`

#### `tests/Feature/Back/FormValidationTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Feature\Back;
+
+use App\Idea;
+use App\Ticket;
+use App\User;
+use Illuminate\Foundation\Testing\RefreshDatabase;
+use Tests\TestCase;
+
+class FormValidationTest extends TestCase
+{
+    use RefreshDatabase;
+
+    /** @test */
+    public function storing_a_ticket_is_validated()
+    {
+        $this->actingAs(factory(User::class)->states('admin')->create())
+             ->post('tickets', ['title' => 'a', 'team_id' => 999])
+             ->assertSessionHasErrors(['requester', 'title', 'body', 'team_id']);
+    }
+
+    /** @test */
+    public function updating_a_ticket_is_validated()
+    {
+        $ticket = factory(Ticket::class)->create();
+
+        $this->actingAs(factory(User::class)->states('admin')->create())
+             ->put("tickets/{$ticket->id}", ['type' => 'x'])
+             ->assertSessionHasErrors(['requester', 'priority', 'type']);
+    }
+
+    /** @test */
+    public function storing_an_idea_is_validated()
+    {
+        $this->actingAs(factory(User::class)->states('admin')->create())
+             ->post('ideas', ['title' => 'a', 'sales_impact' => 11])
+             ->assertSessionHasErrors(['requester', 'title', 'body', 'sales_impact']);
+    }
+
+    /** @test */
+    public function updating_an_idea_is_validated()
+    {
+        $idea = factory(Idea::class)->create();
+
+        $this->actingAs(factory(User::class)->states('admin')->create())
+             ->put("ideas/{$idea->id}", ['title' => 'a'])
+             ->assertSessionHasErrors(['title', 'body'])
+             ->assertSessionDoesntHaveErrors(['requester']);
+    }
+}
```

</td>
</tr>
</table>

---

<a id="e213dfc"></a>

## 27. refactor: extract ticket and idea validation into form requests (God Class)

Commit `e213dfc`

#### `app/Http/Controllers/IdeasController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 namespace App\Http\Controllers;
 
 use App\Idea;
-use App\Rules\ValidRepository;
 
 class IdeasController extends Controller
 {
```

</td>
<td>

```diff
 namespace App\Http\Controllers;
 
 use App\Idea;
+use App\Http\Requests\IdeaRequest;
+use App\Http\Requests\StoreIdeaRequest;
 
 class IdeasController extends Controller
 {
```

</td>
</tr>
<tr>
<td>

```diff
         return view('ideas.create');
     }
 
-    public function update(Idea $idea)
     {
-        $this->validate(request(), [
-            'title'              => 'required|min:3',
-            'body'               => 'required',
-            'repository'         => new ValidRepository,
-            'development_effort' => 'integer|max:10|min:0',
-            'sales_impact'       => 'integer|max:10|min:0',
-            'current_impact'     => 'integer|max:10|min:0',
-        ]);
         $idea->update([
             'title'              => request('title'),
             'body'               => request('body'),
```

</td>
<td>

```diff
         return view('ideas.create');
     }
 
+    public function update(IdeaRequest $request, Idea $idea)
     {
         $idea->update([
             'title'              => request('title'),
             'body'               => request('body'),
```

</td>
</tr>
<tr>
<td>

```diff
         return redirect()->route('ideas.index');
     }
 
-    public function store()
     {
-        $this->validate(request(), [
-            'requester'          => 'required|array',
-            'title'              => 'required|min:3',
-            'body'               => 'required',
-            'repository'         => new ValidRepository,
-            'development_effort' => 'integer|max:10|min:0',
-            'sales_impact'       => 'integer|max:10|min:0',
-            'current_impact'     => 'integer|max:10|min:0',
-        ]);
         $idea = Idea::createAndNotify(request('requester'), request('title'), request('body'), request('repository'), request('tags'));
         $idea->update([
             'development_effort' => request('development_effort'),
```

</td>
<td>

```diff
         return redirect()->route('ideas.index');
     }
 
+    public function store(StoreIdeaRequest $request)
     {
         $idea = Idea::createAndNotify(request('requester'), request('title'), request('body'), request('repository'), request('tags'));
         $idea->update([
             'development_effort' => request('development_effort'),
```

</td>
</tr>
</table>

#### `app/Http/Controllers/TicketsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
 namespace App\Http\Controllers;
 
 use App\Ticket;
 use BadChoice\Thrust\Controllers\ThrustController;
 
```

</td>
<td>

```diff
 
 namespace App\Http\Controllers;
 
+use App\Http\Requests\StoreTicketRequest;
+use App\Http\Requests\UpdateTicketRequest;
 use App\Ticket;
 use BadChoice\Thrust\Controllers\ThrustController;
 
```

</td>
</tr>
<tr>
<td>

```diff
         return view('tickets.create');
     }
 
-    public function store()
     {
-        $this->validate(request(), [
-            'requester' => 'required|array',
-            'title'     => 'required|min:3',
-            'body'      => 'required',
-            'team_id'   => 'nullable|exists:teams,id',
-        ]);
         $ticket = Ticket::createAndNotify(request('requester'), request('title'), request('body'), request('tags'));
         $ticket->updateStatus(request('status'));
 
```

</td>
<td>

```diff
         return view('tickets.create');
     }
 
+    public function store(StoreTicketRequest $request)
     {
         $ticket = Ticket::createAndNotify(request('requester'), request('title'), request('body'), request('tags'));
         $ticket->updateStatus(request('status'));
 
```

</td>
</tr>
<tr>
<td>

```diff
         return back();
     }
 
-    public function update(Ticket $ticket)
     {
-        $this->validate(request(), [
-            'requester' => 'required|array',
-            'priority'  => 'required|integer',
-            'type'      => 'integer',
-            //'subject'   => 'string|nullable',
-            //'summary'   => 'string'
-            //'title'      => 'required|min:3',
-        ]);
         $ticket->updateWith(request('requester'), request('priority'), request('type'))
                 ->updateSummary(request('subject'), request('summary'));
 
```

</td>
<td>

```diff
         return back();
     }
 
+    public function update(UpdateTicketRequest $request, Ticket $ticket)
     {
         $ticket->updateWith(request('requester'), request('priority'), request('type'))
                 ->updateSummary(request('subject'), request('summary'));
 
```

</td>
</tr>
</table>

#### `app/Http/Requests/IdeaRequest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App\Http\Requests;
+
+use App\Rules\ValidRepository;
+use Illuminate\Foundation\Http\FormRequest;
+
+class IdeaRequest extends FormRequest
+{
+    public function authorize()
+    {
+        return true;
+    }
+
+    public function rules()
+    {
+        return [
+            'title'              => 'required|min:3',
+            'body'               => 'required',
+            'repository'         => new ValidRepository,
+            'development_effort' => 'integer|max:10|min:0',
+            'sales_impact'       => 'integer|max:10|min:0',
+            'current_impact'     => 'integer|max:10|min:0',
+        ];
+    }
+}
```

</td>
</tr>
</table>

#### `app/Http/Requests/StoreIdeaRequest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App\Http\Requests;
+
+class StoreIdeaRequest extends IdeaRequest
+{
+    public function rules()
+    {
+        return ['requester' => 'required|array'] + parent::rules();
+    }
+}
```

</td>
</tr>
</table>

#### `app/Http/Requests/StoreTicketRequest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App\Http\Requests;
+
+use Illuminate\Foundation\Http\FormRequest;
+
+class StoreTicketRequest extends FormRequest
+{
+    public function authorize()
+    {
+        return true;
+    }
+
+    public function rules()
+    {
+        return [
+            'requester' => 'required|array',
+            'title'     => 'required|min:3',
+            'body'      => 'required',
+            'team_id'   => 'nullable|exists:teams,id',
+        ];
+    }
+}
```

</td>
</tr>
</table>

#### `app/Http/Requests/UpdateTicketRequest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace App\Http\Requests;
+
+use Illuminate\Foundation\Http\FormRequest;
+
+class UpdateTicketRequest extends FormRequest
+{
+    public function authorize()
+    {
+        return true;
+    }
+
+    public function rules()
+    {
+        return [
+            'requester' => 'required|array',
+            'priority'  => 'required|integer',
+            'type'      => 'integer',
+        ];
+    }
+}
```

</td>
</tr>
</table>

---

<a id="5990128"></a>

## 28. fix: score reopened kpi only when ticket becomes solved (Security & Config)

Commit `5990128`

#### `app/Kpi/ReopenedKpi.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         if ($previousStatus == Ticket::STATUS_CLOSED && $ticket->status < Ticket::STATUS_SOLVED) {
             return -1;
         }
-        if ($previousStatus < Ticket::STATUS_SOLVED && Ticket::STATUS_SOLVED) {
             return 1;
         }
 
```

</td>
<td>

```diff
         if ($previousStatus == Ticket::STATUS_CLOSED && $ticket->status < Ticket::STATUS_SOLVED) {
             return -1;
         }
+        if ($previousStatus < Ticket::STATUS_SOLVED && $ticket->status == Ticket::STATUS_SOLVED) {
             return 1;
         }
 
```

</td>
</tr>
</table>

#### `tests/Feature/Back/KpisTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
         $ticket1->addComment($user, "A requester comment",  Ticket::STATUS_OPEN);
         $ticket2->addComment($user, "A requester comment",  Ticket::STATUS_SOLVED);
 
-        $this->assertEquals(1/2, (new ReopenedKpi)->forUser($user) );
     }
 //- Reopened ratio
 //- Satisfaction ratio
```

</td>
<td>

```diff
         $ticket1->addComment($user, "A requester comment",  Ticket::STATUS_OPEN);
         $ticket2->addComment($user, "A requester comment",  Ticket::STATUS_SOLVED);
 
+        $this->assertEquals(1/3, (new ReopenedKpi)->forUser($user) );
     }
 //- Reopened ratio
 //- Satisfaction ratio
```

</td>
</tr>
</table>

#### `tests/Unit/ReopenedKpiTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Unit;
+
+use App\Kpi\ReopenedKpi;
+use App\Ticket;
+use PHPUnit\Framework\TestCase;
+
+class ReopenedKpiTest extends TestCase
+{
+    private function ticket($status)
+    {
+        $ticket          = new Ticket;
+        $ticket->user_id = 1;
+        $ticket->status  = $status;
+
+        return $ticket;
+    }
+
+    /** @test */
+    public function scores_solving_reopening_and_neutral_changes()
+    {
+        $this->assertEquals(1, ReopenedKpi::score($this->ticket(Ticket::STATUS_SOLVED), Ticket::STATUS_OPEN));
+        $this->assertEquals(-1, ReopenedKpi::score($this->ticket(Ticket::STATUS_OPEN), Ticket::STATUS_SOLVED));
+        $this->assertEquals(-1, ReopenedKpi::score($this->ticket(Ticket::STATUS_OPEN), Ticket::STATUS_CLOSED));
+        $this->assertEquals(0, ReopenedKpi::score($this->ticket(Ticket::STATUS_PENDING), Ticket::STATUS_OPEN));
+        $this->assertEquals(0, ReopenedKpi::score($this->ticket(Ticket::STATUS_OPEN), Ticket::STATUS_OPEN));
+    }
+}
```

</td>
</tr>
</table>

---

<a id="bc03560"></a>

## 29. fix: authorize lead updates with the lead policy (Security & Config)

Commit `bc03560`

#### `app/Http/Controllers/LeadsController.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
 
     public function update(Lead $lead)
     {
         $lead->update(request()->all());
 
         return redirect()->route('leads.index');
```

</td>
<td>

```diff
 
     public function update(Lead $lead)
     {
+        $this->authorize('update', $lead);
+
         $lead->update(request()->all());
 
         return redirect()->route('leads.index');
```

</td>
</tr>
</table>

#### `app/Policies/LeadPolicy.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
             $user->teamsLeads()->pluck('id')->contains($lead->id);
     }
 
     public function assignToTeam(User $user, Lead $lead)
     {
         return false;
```

</td>
<td>

```diff
             $user->teamsLeads()->pluck('id')->contains($lead->id);
     }
 
+    public function update(User $user, Lead $lead)
+    {
+        return $this->view($user, $lead);
+    }
+
     public function assignToTeam(User $user, Lead $lead)
     {
         return false;
```

</td>
</tr>
</table>

#### `tests/Feature/Back/LeadAuthorizationTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Feature\Back;
+
+use App\Lead;
+use App\User;
+use Illuminate\Foundation\Testing\RefreshDatabase;
+use Tests\TestCase;
+
+class LeadAuthorizationTest extends TestCase
+{
+    use RefreshDatabase;
+
+    /** @test */
+    public function a_user_can_not_update_a_lead_they_can_not_view()
+    {
+        $lead = factory(Lead::class)->create(['company' => 'Old']);
+
+        $this->actingAs(factory(User::class)->create())
+             ->put("leads/{$lead->id}", ['company' => 'New'])
+             ->assertStatus(403);
+
+        $this->assertEquals('Old', $lead->fresh()->company);
+    }
+
+    /** @test */
+    public function the_lead_owner_can_update_it()
+    {
+        $user = factory(User::class)->create();
+        $lead = factory(Lead::class)->create(['user_id' => $user->id, 'company' => 'Old']);
+
+        $this->actingAs($user)->put("leads/{$lead->id}", ['company' => 'New'])->assertRedirect(route('leads.index'));
+
+        $this->assertEquals('New', $lead->fresh()->company);
+    }
+}
```

</td>
</tr>
</table>

---

<a id="67992f9"></a>

## 30. fix: compare api token with hash_equals (Security & Config)

Commit `67992f9`

#### `app/Http/Middleware/ApiAuth.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
      */
     public function handle($request, Closure $next)
     {
-        if (request()->header('token') != config('handesk.api_token')) {
             return response()->json(['error' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
         }
 
```

</td>
<td>

```diff
      */
     public function handle($request, Closure $next)
     {
+        if (! hash_equals((string) config('handesk.api_token'), (string) $request->header('token'))) {
             return response()->json(['error' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
         }
 
```

</td>
</tr>
</table>

#### `tests/Feature/Api/ApiAuthTest.php`

<table>
<tr><th width="50%">Previous</th><th width="50%">Current</th></tr>
<tr>
<td>

```diff
(no code)
```

</td>
<td>

```diff
+<?php
+
+namespace Tests\Feature;
+
+use App\Team;
+use Illuminate\Foundation\Testing\RefreshDatabase;
+use Tests\TestCase;
+
+class ApiAuthTest extends TestCase
+{
+    use RefreshDatabase;
+
+    /** @test */
+    public function a_numerically_equal_token_is_rejected()
+    {
+        config(['handesk.api_token' => '1000']);
+
+        $team = factory(Team::class)->create();
+        $this->getJson("api/teams/{$team->id}/tickets", ['token' => '1e3'])->assertStatus(403);
+    }
+
+    /** @test */
+    public function a_missing_token_is_rejected()
+    {
+        $team = factory(Team::class)->create();
+        $this->getJson("api/teams/{$team->id}/tickets")->assertStatus(403);
+    }
+}
```

</td>
</tr>
</table>
