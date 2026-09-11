# Designer Site — Кастомная тема WordPress

Кастомная WordPress-тема для сайта-портфолио графического дизайнера маркетплейсов. Полноценный сайт с каталогом услуг, портфолио проектов, FAQ и динамическим контентом через ACF.

> **Важно:** Репозиторий содержит **только кастомную тему**, а не весь WordPress. Ядро CMS и плагины устанавливаются отдельно.

## Стек

**Backend / CMS:**
- WordPress 6.x (кастомная тема с нуля)
- PHP 8+
- ACF Pro (Advanced Custom Fields)
- 5 кастомных типов записей (CPT)

**Frontend:**
- Vite 8.0 (современная сборка)
- SCSS (sass-embedded)
- Swiper 14 (слайдеры)
- Vanilla JavaScript ES6+ (ES modules)
- Autoprefixer + PostCSS

## Кастомные типы записей

| Тип | Публичный | Назначение |
|-----|-----------|------------|
| `service` | ✅ `/services/` | Услуги дизайнера |
| `project` | ✅ `/portfolio/` | Портфолио работ |
| `faq` | ✅ `/faq/` | Вопросы-ответы |
| `step` | ❌ Нет | Этапы работы |
| `slide` | ❌ Нет | Слайды баннера |

### 1. Клонировать репозиторий
```bash
git clone git@github.com:DmPe91/designer-site.git
