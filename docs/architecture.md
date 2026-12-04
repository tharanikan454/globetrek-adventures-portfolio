# GlobeTrek Adventures structure

~~~mermaid
flowchart LR
    V["Visitor"] --> P["HTML, CSS and JavaScript pages"]
    P --> H["PHP authentication and request handlers"]
    U["Staff or admin session"] --> D["PHP role dashboards"]
    H --> Q["PDO database connection"]
    D --> Q
    Q --> M[("MariaDB or MySQL")]
~~~

| Table | Purpose |
| --- | --- |
| `users` | Customer, staff and administrator accounts |
| `services` | Travel services with category, price, location and image reference |
| `bookings` | Booking requests and their status |
| `customer_queries` | Submitted contact enquiries |
| `login_history` | Sign-in activity |

The [schema](../database/globetrek_db.sql) records the database relationships. The static public content under the project root and `assets` is separate from the dynamic service data served by PHP. The supplied edition's code lives under `backend/`.
