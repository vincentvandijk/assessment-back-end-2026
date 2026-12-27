# Back-end coding assessment 2026

This project implements four assessment tasks in PHP 8.5 with Symfony and Doctrine. The first three run as Symfony
Console commands. The fourth provides an HTTP API for booking subsidised taxi rides.

The assessment solutions were developed independently of AI. AI tools helped draft documentation, generate boilerplate
code and write tests.

## Table of contents

- [Requirements](#requirements)
- [Setup](#setup)
- [Code quality, testing and architecture](#code-quality-testing-and-architecture)
  - [Code quality and testing](#code-quality-and-testing)
  - [Layered architecture and domain-driven design](#layered-architecture-and-domain-driven-design)
- [Opdracht 1 – FizzBuzz](#opdracht-1--fizzbuzz)
- [Opdracht 2 – Partition a list](#opdracht-2--partition-a-list)
- [Opdracht 3 – Find Mondays in a date range](#opdracht-3--find-mondays-in-a-date-range)
- [Opdracht 4 – Subsidised taxi rides in Utrecht](#opdracht-4--subsidised-taxi-rides-in-utrecht)
  - [1. List Utrecht residents](#1-list-utrecht-residents)
  - [2. Book a ride](#2-book-a-ride)
  - [3. List a taxi company’s rides](#3-list-a-taxi-companys-rides)
  - [4. Initialise annual budgets](#4-initialise-annual-budgets)
  - [Fixture scenarios](#fixture-scenarios)
- [TODOs](#todos)

## Requirements

- Docker with Docker Compose and a running Docker daemon
- [just](https://just.systems/) 1.55.0 or later
- curl for the HTTP examples
- Local ports `8000` (nginx) and `3306` (MySQL) available

PHP and Composer run inside Docker.

## Setup

Run all commands from the project root. Start by building the Docker images, starting the containers, installing
Composer dependencies and applying the database migrations.

```sh
just init
```

For Opdracht 1–3, omit the arguments to let Symfony Console prompt for input, or supply them with
`--no-interaction` when running from a script.

For the fourth task, load the eight fixture scenarios and initialise their annual budgets.

**Warning**. After confirmation, the following command replaces all application data in the development database,
including existing rides. Use a disposable development database.

```sh
just fixtures
```

The API is available at `http://127.0.0.1:8000/v1`. Run `just docker-down` to stop the environment and `just docker-up`
to start it again.

## Code quality, testing and architecture

### Code quality and testing

Run the full set of checks through Composer in the PHP container.

```sh
just composer test
```

GitHub Actions runs the same checks on every push. You can also run each tool separately.

| Tool | Command | What it checks |
| --- | --- | --- |
| PHPUnit | `just composer phpunit` | Runs the unit suite in `tests/Unit`. It covers Opdracht 1–3, including expected output, invalid input and interactive prompts. |
| PHPStan | `just composer phpstan` | Statically analyses `src/` and `tests/` at the maximum level for type errors and other defects. |
| PHP-CS-Fixer | `just composer php-cs-fixer` | Checks PSR-12 formatting in `src/` and `tests/` and shows the proposed changes. Apply them with `just composer php-cs-fixer:fix`. |
| Deptrac | `just composer deptrac` | Checks dependencies against the module and layer rules in `deptrac.modules.yaml` and `deptrac.layers.yaml`. |

The HTTP examples and fixtures in Opdracht 4 support manual verification. Automated coverage of the ride-booking
workflow remains on the TODO list.

### Layered architecture and domain-driven design

Opdracht 4 uses domain-driven design (DDD) to organise code around business concepts such as residents, decisions,
annual budgets and rides. Business rules live with the models they govern. For example, `DecisionBudget` rejects a
reservation that exceeds the remaining kilometres.

- `Domain/` contains business models, rules and repository interfaces.
- `Application/` coordinates use cases such as booking a ride or initialising annual budgets.
- `Infrastructure/` implements persistence and queries with Doctrine.
- `Presentation/` exposes HTTP controllers and console commands.
- `Api/` defines the public PHP contracts that other modules can use.

For example, the `Ride` application handler uses the public contracts of `TaxiCompany` to find the company serving
the resident’s zone and of `Decision` to reserve kilometres. The `Decision` module owns the budget rules, and the
`Ride` handler owns the booking transaction. Deptrac checks that cross-module PHP dependencies use published contracts
and that domain code stays within its allowed dependencies, which include Doctrine mapping attributes and Symfony’s
UID component.

## Opdracht 1 – FizzBuzz

Print each step between two increasing positive integers, including both bounds. Multiples of 3 show `Fizz`, multiples
of 5 show `Buzz` and multiples of both show `FizzBuzz`. Other steps show only the step number and a colon.

```sh
# Non-interactive
just console app:fizz-buzz:print 1 15 --no-interaction

# Interactive
just console app:fizz-buzz:print
```

## Opdracht 2 – Partition a list

Split a list of integers into groups while preserving their order. The maximum group size must be at least 1.
The example produces `[1, 2, 3]`, `[4, 5, 6]`, `[7, 8, 9]` and `[10]`. An optional third argument sets the
separator, which defaults to a comma.

```sh
# Non-interactive
just console app:partition-list:print 1,2,3,4,5,6,7,8,9,10 3 --no-interaction

# Interactive
just console app:partition-list:print
```

## Opdracht 3 – Find Mondays in a date range

Supply a start date and a later end date in `YYYY-MM-DD` format. The command lists Mondays whose entire week, from
Monday through Sunday, fits within the inclusive range. The example returns **5 and 12 January 2026** and includes
each ISO week number and corresponding Sunday.

```sh
# Non-interactive
just console app:period-mondays:print 2026-01-01 2026-01-21 --no-interaction

# Interactive
just console app:period-mondays:print
```

## Opdracht 4 – Subsidised taxi rides in Utrecht

Under the Dutch Social Support Act (Wmo), Utrecht residents with a disability can apply for subsidised transport. When
the municipality approves an application, it issues a decision that sets the number of kilometres the resident can
travel each year. The resident’s home address determines their service zone and the taxi company responsible for their
rides.

Call centre staff can look up residents and book rides. Taxi companies can retrieve the rides assigned to them.
Authentication is outside the scope of the assessment, so anyone with a company ID can retrieve that company’s rides
from the local API.

### 1. List Utrecht residents

The fixtures include Amsterdam residents so you can verify that the Utrecht filter excludes residents from another
municipality. Start by listing all eight residents.

```sh
curl -sS http://127.0.0.1:8000/v1/residents
```

Copy the `municipalityId` of a resident on Markt or Parklaan and replace `UTRECHT_ID` in the following request.
Municipality IDs change each time you reload the fixtures.

```sh
curl -sS 'http://127.0.0.1:8000/v1/residents?municipalityId=UTRECHT_ID&page=1&limit=25'
```

The filter returns the four Utrecht residents D, E, F and G. Pages start at 1. The default page size is 25, and `limit`
accepts values from 1 to 100.

### 2. Book a ride

Resident G lives at Markt 7A in Utrecht Centrum and has 25 km available. Pass the resident’s `id` as `residentId`
(UUIDv7) and the distance in kilometres as `amount` (a positive integer).

```sh
curl -i http://127.0.0.1:8000/v1/rides \
  -H 'Content-Type: application/json' \
  -d '{"residentId":"019b5b00-1234-7890-abcd-000000000007","amount":25}'
```

The API uses the resident’s address and zone to select Domstad Taxi. It then checks that the decision is active at the
time of booking and that the annual budget covers the ride. The reservation and ride are saved together in a single
database transaction. Row locks prevent concurrent bookings from spending the same kilometres twice.

The first booking returns **HTTP 201**. The JSON response contains `id`, `taxiCompanyId`, `decisionBudgetId`, `amount`,
`status` (`booked`) and `bookedAt`. Save the `taxiCompanyId` for the next step.

Repeat the request. The first ride used all 25 km, so the API returns **HTTP 409**.

### 3. List a taxi company’s rides

Replace `TAXI_COMPANY_ID` with the `taxiCompanyId` from the successful booking.

```sh
curl -sS 'http://127.0.0.1:8000/v1/taxi-companies/TAXI_COMPANY_ID/rides'
```

The response lists the company’s booked, completed and cancelled rides, newest first. A company with no rides returns
`[]`. An invalid UUIDv7 returns HTTP 400 and an unknown company returns HTTP 404.

### 4. Initialise annual budgets

The command creates missing kilometre budgets for active decisions for the current calendar year. To run it automatically
on 1 January, configure an external scheduler. If a budget is still missing when a ride is booked, the API creates it
on demand.

```sh
just initialize-budgets
```

Rerunning the command preserves existing budgets, including kilometres already spent and records from previous years.
The underlying decision must still be active when a budget is created. Annual renewal of the decision itself remains to
be implemented.

### Fixture scenarios

The table shows the expected result of each resident’s first 25 km booking after loading the fixtures. To try another
scenario, change the last digit of the `residentId` in step 2. Resident IDs stay the same across fixture resets.

| Resident | Last digit | Address    | Decision and starting budget                             | Expected result                            |
|----------|------------|------------|----------------------------------------------------------|--------------------------------------------|
| A        | 1          | Kade 1     | Active, 100 km                                           | 201 · Amstel Taxi, 75 km left              |
| B        | 2          | Kade 2     | Active, 10 km                                            | 409 · Insufficient budget                  |
| C        | 3          | Kade 3     | Expired                                                  | 409 · No active decision                   |
| D        | 4          | Markt 4    | Stopped                                                  | 409 · No active decision                   |
| E        | 5          | Markt 5    | No decision                                              | 409 · No active decision                   |
| F        | 6          | Parklaan 6 | Active, 100 km                                           | 409 · No taxi company assigned to the zone |
| G        | 7          | Markt 7A   | Active, 25 km                                            | 201 · Domstad Taxi, 0 km left              |
| H        | 8          | Kade 1     | One expired decision and one active decision with 100 km | 201 · Amstel Taxi, 75 km left              |

A and H share an address but have independent budgets. H also lets you verify that the booking uses the active decision.

## TODOs

- [ ] Enforce API authorization based on the roles named in the assessment. Allow call centre staff to list residents
  and book rides. Allow taxi company users to list only the rides assigned to their own company.
- [ ] Add command and query buses so controllers can dispatch commands and queries without depending on their handlers.
- [ ] Add a dedicated ID class for each model, such as `ResidentId` and `RideId`.
- [ ] Add unit, feature and end-to-end tests for all non-command classes.
- [ ] Use [Problem Details (RFC 9457)](https://www.rfc-editor.org/rfc/rfc9457) for API errors instead of simple JSON
  error responses.
- [ ] Document module boundaries with examples. Direct references between the `Domain/` layers of different modules are
  prohibited. All cross-module references must go through the target module’s public `Api/` layer. For example, `Ride`
  reserves kilometres through `Decision/Api/ReserveBudget/`, leaving budget management within `Decision`.
