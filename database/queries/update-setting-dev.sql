UPDATE `core_settings`
SET core_settings.value = REPLACE(core_settings.value, "https://7learn.com", "https://dev.7learn.com")
WHERE core_settings.value LIKE 'https://7learn.com%';

UPDATE `core_settings`
SET core_settings.value = REPLACE(core_settings.value, "https://team.7learn.com", "https://devteam.7learn.com")
WHERE core_settings.value LIKE 'https://team.7learn.com%';