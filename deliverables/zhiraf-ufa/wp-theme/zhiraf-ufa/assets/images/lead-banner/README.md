# Панорамные фоны баннера заявки (посадочные /tour/{slug}/)

## Куда класть файлы

- **По направлению:** `assets/images/lead-banner/{slug}.jpg` (slug как в URL: `tailand`, `vietnam`, `kitaj`, `oae`…).
- **Общий запасной:** `assets/images/lead-banner/default.jpg`.
- **Глобальный legacy:** `assets/images/lead-sunset-sea.jpg` (если нет `default.jpg`).
- Последний системный fallback: `resort-maldivy-atoll-2.jpg`.

Маппинг и `object-position` — `inc/destination-lead-banner.php` (`zhiraf_ufa_destination_lead_banner_registry()`).

## Требования к кадру (Pexels / сток)

1. **Ориентация:** landscape 16:9 … 2:1, ширина ≥ 1920px, без вертикалки и жёсткого кропа.
2. **Композиция:** спокойный горизонт / море / закат, много «воздуха» в центре (под заголовок и строку формы), без крупных лиц и пёстрого переднего плана по центру.
3. **Цвет:** тёплые природные тона, без неона; поверх на десктопе градиент 42–52% в CSS.
4. **Реализм:** живая фотография.

## Чек-лист по направлениям

| Slug | Файл | Запросы Pexels | `object-position` |
|------|------|----------------|-------------------|
| tailand | `lead-banner/tailand.jpg` | thailand beach sunset wide landscape · phuket ocean horizon calm water · tropical coastline dusk wide | center 42% |
| vietnam | `lead-banner/vietnam.jpg` | vietnam coast sunset wide view · calm bay water sunset landscape · tropical beach horizon evening | center 38% |
| kitaj (Санья/Китай) | `lead-banner/kitaj.jpg` | tropical beach palm sunset wide · calm sea bay horizon landscape · coastal sunset warm light wide · hainan sanya beach dusk wide | center 45% |
| oae | `lead-banner/oae.jpg` | desert sunset dunes wide landscape · calm sea sunset horizon view · warm coastal evening wide · dubai beach dusk wide | center 55% |
| turciya | `lead-banner/turciya.jpg` | mediterranean coast sunset wide · calm turquoise sea horizon wide · peaceful beach dusk landscape | center 40% |
| egipet | `lead-banner/egipet.jpg` | red sea coast sunset wide · calm ocean horizon evening wide · peaceful beach dusk landscape | center 45% |
| maldivy | `lead-banner/maldivy.jpg` | maldives lagoon sunset wide · calm ocean horizon warm light wide · tropical atoll dusk landscape | center 48% |
| sejshely | `lead-banner/sejshely.jpg` | seychelles beach sunset wide · calm tropical ocean horizon wide | center 42% |
| indoneziya | `lead-banner/indoneziya.jpg` | bali coast sunset wide landscape · calm sea horizon tropical evening | center 45% |
| shri-lanka | `lead-banner/shri-lanka.jpg` | sri lanka coast sunset wide · calm ocean horizon evening wide | center 40% |
| indiya | `lead-banner/indiya.jpg` | goa beach sunset wide landscape · calm sea horizon warm evening | center 45% |
| uzbekistan | `lead-banner/uzbekistan.jpg` | silk road desert sunset wide · warm evening landscape wide horizon | center 50% |
| gruziya | `lead-banner/gruziya.jpg` | black sea coast sunset wide · mountain lake calm evening wide | center 35% |
| armeniya | `lead-banner/armeniya.jpg` | armenia mountains sunset wide · calm lake evening wide landscape | center 40% |
| rossiya | `lead-banner/rossiya.jpg` | russian lake sunset wide landscape · calm forest lake evening wide | center 50% |
| abkhaziya | `lead-banner/abkhaziya.jpg` | black sea coast sunset wide · calm bay water evening landscape | center 45% |
| moskva | `lead-banner/moskva.jpg` | moscow river sunset wide skyline · city skyline dusk wide calm | center 60% |
| sankt-peterburg | `lead-banner/sankt-peterburg.jpg` | saint petersburg canal sunset wide · neva river evening wide calm | center 55% |
| kaliningrad | `lead-banner/kaliningrad.jpg` | baltic sea coast sunset wide · calm beach dunes evening wide | center 45% |
| **любое новое** | `lead-banner/{slug}.jpg` | calm ocean sunset horizon wide · peaceful beach dusk landscape · warm evening sea wide shot | center 45% |

Пока нет `lead-banner/{slug}.jpg`, подставляется `fallback` из реестра (часто `dest-{country}.jpg`), затем `default.jpg` → `lead-sunset-sea.jpg` → `resort-maldivy-atoll-2.jpg`.

## Вёрстка

- **≥768px:** фото `object-fit: cover`, фокус из `--lead-banner-focal` на `.dest-landing-cta__shell`.
- **&lt;768px:** фото скрыто, фон `#F5F0E8`, тёмный текст (без вертикального растягивания фото).