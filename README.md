# After-Hours Order Intake with Laravel MCP

A demo MCP server that takes customer orders through an AI assistant when the
office is closed, so the team can follow them up on the next working day.

> Demo project without authentication. Not for production use.

## The Problem

Customers may want to order outside office hours, when nobody is available to
respond. Here, an AI assistant answers product questions and records the order.

## How It Works

```mermaid
flowchart LR
    U[Customer] <--> A[AI app + LLM]
    A <-->|MCP over HTTP| S[Laravel MCP Server]
    S <--> D[(Database)]
    D -.-> T[Office team, next working day]
```

The LLM handles the conversation and picks the tools. The server validates
input, calculates prices, and stores the order.

## Tools

| Tool | Purpose |
|---|---|
| `search_products` | Search products (up to 20 results) |
| `get_product` | Get product details |
| `create_order` | Record a new order |

## Getting Started

Requirements: PHP, Composer, Node.js (for MCP Inspector), and a database.

```bash
git clone <repo-url>
cd laravel-mcp-after-hours-orders
composer install
cp .env.example .env
php artisan key:generate
# set your database connection in .env
php artisan migrate --seed
php artisan serve
```

Endpoint: `http://127.0.0.1:8000/mcp/shop`

## Try It

With MCP Inspector:

```bash
php artisan mcp:inspector mcp/shop
```

With Claude Code:

```bash
claude mcp add --transport http orders http://127.0.0.1:8000/mcp/shop
```

Sample conversation:

1. "What products do you have?"
2. "I'd like 2 of the first one."
3. "My name is Budi, phone 08123456789."
4. "Yes, please place the order."

## Design Decisions

- **Prices are calculated server-side.** The LLM only sends product IDs and
  quantities.
- **LLM input is not trusted.** All parameters are validated.
- **Orders are atomic.** Customer, order, and items are saved in one
  transaction.
- **No order history.** Without login, the server cannot verify who owns an
  order.
- **Confirmation before ordering** is requested through server instructions.
  It guides the LLM but is not a security guarantee.

## Limitations and Roadmap

- [ ] Office-hours awareness (the server does not check the time)
- [ ] Notify the team about new orders
- [ ] Authentication (OAuth 2.1)
- [ ] Duplicate order prevention (idempotency)
- [ ] Order history and cancellation
- [ ] Stock and payment