# Back-end coding assessment 2026

This project implements four assessment tasks in PHP 8.5 with Symfony and Doctrine. The first three run as Symfony
Console commands. The fourth provides an HTTP API for booking subsidised taxi rides.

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

You can now run the first three tasks.

For the fourth task, load the eight fixture scenarios and initialise their annual budgets.

**Warning**. After confirmation, the following command replaces all application data in the development database,
including existing rides. Use a disposable development database.

```sh
just fixtures
```

The API is available at `http://127.0.0.1:8000/v1`. Run `just docker-down` to stop the environment and `just docker-up`
to start it again.

## Opdracht 1 – FizzBuzz

Print each step in an inclusive range. Both arguments must be positive integers, and the second must be greater than the
first.

For scripts, pass both bounds and use `--no-interaction` to disable prompts.

```sh
just console app:fizz-buzz:print 1 15 --no-interaction
```

The command prints `Fizz` for multiples of 3, `Buzz` for multiples of 5 and `FizzBuzz` for multiples of both. Other
steps show only the step number and a colon. The example ends with `Step 15: FizzBuzz`.

The CLI arguments are optional. Run the command on its own and Symfony Console will prompt for both bounds.

```sh
just console app:fizz-buzz:print
```

## Opdracht 2 – Partition a list

Split a list of integers into groups of a given maximum size while preserving the original order. The final group may
contain fewer elements.

For scripts, pass the list and group size with `--no-interaction`.

```sh
just console app:partition-list:print 1,2,3,4,5,6,7,8,9,10 3 --no-interaction
```

The four groups are `[1, 2, 3]`, `[4, 5, 6]`, `[7, 8, 9]` and `[10]`. The group size must be at least 1. An optional
third argument sets the separator, which defaults to a comma.

The CLI arguments are optional. Run the command on its own and Symfony Console will prompt for the separator, list and
group size.

```sh
just console app:partition-list:print
```

## Opdracht 3 – Find Mondays in a date range

Supply a start date and a later end date in `YYYY-MM-DD` format. The command lists Mondays only when the entire week,
from Monday through Sunday, falls within the inclusive date range.

For scripts, pass both dates with `--no-interaction`.

```sh
just console app:period-mondays:print 2026-01-01 2026-01-21 --no-interaction
```

The qualifying Mondays are **5 and 12 January 2026**. The output also shows each ISO week number and the corresponding
Sunday. The week starting on 19 January ends on 25 January, outside the range.

The CLI arguments are optional. Run the command on its own and Symfony Console will prompt for the start and end dates.

```sh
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

The fixtures include residents of Utrecht and Amsterdam. Start by listing all eight residents.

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
time of booking and that the annual budget covers the ride. The API reserves the kilometres and saves the ride in a
single database transaction. Row locks prevent concurrent bookings from spending the same kilometres twice.

The first booking returns **HTTP 201**. The JSON response contains `id`, `taxiCompanyId`, `decisionBudgetId`, `amount`,
`status` (`booked`) and `bookedAt`. Save the `taxiCompanyId` for the next step.

Repeat the request. The first ride used all 25 km, so the API returns **HTTP 409**. A rejected booking leaves the budget
unchanged and creates no additional ride.

### 3. List a taxi company’s rides

Replace `TAXI_COMPANY_ID` with the `taxiCompanyId` from the successful booking.

```sh
curl -sS 'http://127.0.0.1:8000/v1/taxi-companies/TAXI_COMPANY_ID/rides'
```

The response lists the company’s booked, completed and cancelled rides, newest first. A company with no rides returns
`[]`. An invalid UUIDv7 returns HTTP 400 and an unknown company returns HTTP 404.

### 4. Initialise annual budgets

Each active decision has a separate kilometre budget for each calendar year. The API automatically creates a missing
budget on the first booking of the year. To initialise budgets for all active decisions in advance, run the following
command.

```sh
just initialize-budgets
```

The command creates only missing budgets for the current year. It is safe to run repeatedly. It preserves previous
years’ records and any kilometres already spent this year.

To initialise budgets automatically on 1 January, schedule the command externally. The project includes no scheduler.
Annual renewal of the decision itself is a separate process and is currently unimplemented. Expired or stopped decisions
are ineligible for a new budget.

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
- [ ] Add a dedicated ID class for each model, such as `ResidentId` and `RideId`.
- [ ] Add unit, feature and end-to-end tests for all non-command classes.
- [ ] Use [Problem Details (RFC 9457)](https://www.rfc-editor.org/rfc/rfc9457) for API errors instead of simple JSON
  error responses.
- [ ] Document module boundaries with examples. Direct references between the `Domain/` layers of different modules are
  prohibited. All cross-module references must go through the target module’s public `Api/` layer. For example, `Ride`
  reserves kilometres through `Decision/Api/ReserveBudget/`, leaving budget management within `Decision`.
