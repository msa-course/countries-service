# Countries Service

REST API сервис для работы со странами на Laravel 13.

## Требования

- PHP >=8.3
- Composer
- Node.js & npm

## Установка

```bash
git clone https://github.com/msa-course/countries-service
cd countries-service

composer setup
composer test
```

## Запуск в dev окружении

```bash
composer run dev
```

## Подключение к MCP серверу

```json
{
    "mcpServers": {
        "countries": {
            "command": "php",
            "args": ["/Users/user/change-me/path-to/countries-service/artisan", "mcp:start", "countries"]
        }
    }
}
```


