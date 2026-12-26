# Ride booking assessment

## Run locally

Install Docker with Docker Compose and [just](https://just.systems/) 1.55 or newer. From the project root, start the containers, install Composer dependencies and apply the migrations.

```sh
just init
```

**Use a disposable development database.** The next command asks for confirmation, then replaces all application data, including existing rides. It preserves the schema and migration history.

```sh
just fixtures
```

The API is available at `http://127.0.0.1:8000`. Run `just fixtures` again to restore the starting budgets and remove bookings. The fixture bundle is enabled only in the Symfony `dev` and `test` environments.

## Try a booking

List the residents and book a ride for resident A.

```sh
curl -sS http://127.0.0.1:8000/v1/residents

curl -i http://127.0.0.1:8000/v1/rides \
  -H 'Content-Type: application/json' \
  -d '{"residentId":"019b5b00-1234-7890-abcd-000000000001","amount":25}'
```

Expect HTTP 201 and a booked ride with the selected taxi company and decision IDs. The server finds the company through the resident’s address and zone. A successful booking reserves the positive integer `amount` against the active decision. A rejected booking leaves the budget unchanged.

## List a taxi company's rides

Copy the `taxiCompanyId` from a successful booking response into the URL.

```sh
curl -sS 'http://127.0.0.1:8000/v1/taxi-companies/YOUR_TAXI_COMPANY_ID/rides'
```

The response is a JSON array of all booked, completed and cancelled rides recorded for that company, newest first. Each item has the same fields as the booking response. A company with no rides returns `[]`. An unknown company returns HTTP 404 and an invalid UUID v7 returns HTTP 400.

The assessment API has no authentication. Anyone with a company ID can request its rides.

## Fixture scenarios

The table shows the first booking attempt for **amount 25** after a reset. Replace the resident ID in the example above to try another case. Resident IDs stay the same across resets. Decision dates are relative to the day the fixtures are loaded.

| Case | Resident ID | Address | Decision and starting budget | Expected result |
| --- | --- | --- | --- | --- |
| A | `019b5b00-1234-7890-abcd-000000000001` | Kade 1 | Active, 100 | 201 · Amstel Taxi, 75 left |
| B | `019b5b00-1234-7890-abcd-000000000002` | Kade 2 | Active, 10 | 409 · Insufficient budget |
| C | `019b5b00-1234-7890-abcd-000000000003` | Kade 3 | Expired, 100 | 409 · No active decision |
| D | `019b5b00-1234-7890-abcd-000000000004` | Markt 4 | Stopped, 100 | 409 · No active decision |
| E | `019b5b00-1234-7890-abcd-000000000005` | Markt 5 | No decision | 409 · No active decision |
| F | `019b5b00-1234-7890-abcd-000000000006` | Parklaan 6 | Active, 100 | 409 · No company assigned to the zone |
| G | `019b5b00-1234-7890-abcd-000000000007` | Markt 7A | Active, 25 | 201 · Domstad Taxi, 0 left |
| H | `019b5b00-1234-7890-abcd-000000000008` | Kade 1 | Expired, 10 and active, 100 | 201 · Amstel Taxi uses the active decision, 75 left |

Repeat **G** to verify that a second booking returns HTTP 409. **A** and **H** share an address and have independent budgets.

## Filter and paginate residents

Amsterdam West contains A, B, C and H. Utrecht Centrum contains D, E and G. Utrecht Oost contains F and has no assigned taxi company. Municipality IDs are generated on each reset. Copy a `municipalityId` from the resident list to filter by that municipality.

```sh
curl -sS 'http://127.0.0.1:8000/v1/residents?page=2&limit=3'
curl -sS "http://127.0.0.1:8000/v1/residents?municipalityId=YOUR_MUNICIPALITY_ID"
```

Each municipality filter returns four residents. Pagination starts at page 1 and defaults to 25 results per page.
