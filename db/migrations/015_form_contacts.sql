-- 015_form_contacts.sql
-- Autopilot moderacji, etap 1 (ADR-019): dane kontaktowe osób zgłaszających narzędzia.
--
-- Osobna tabela, a nie raw_json w scrape_queue: kolejkę czyta potok (OpenAI) i inne
-- projekty, a imię i e-mail mają nie trafiać ani do AI, ani poza panel admina.
--
-- Kto korzysta: public_html/zglos.php (INSERT), admin/index.php (SELECT) i
-- scraper/process_submissions.php (DELETE po 90 dniach). Wszyscy kluczem service_role.
-- RLS włączone bez polityk, uprawnienia ról API odebrane (jak scrape_queue, migracja 005).
--
-- Idempotentna i addytywna: nie zmienia istniejących tabel.

CREATE TABLE IF NOT EXISTS public.form_contacts (
  queue_id   uuid PRIMARY KEY REFERENCES public.scrape_queue(id) ON DELETE CASCADE,
  name       text NOT NULL,
  email      text NOT NULL,
  created_at timestamptz NOT NULL DEFAULT now()
);

CREATE INDEX IF NOT EXISTS form_contacts_created_at_idx ON public.form_contacts (created_at);

ALTER TABLE public.form_contacts ENABLE ROW LEVEL SECURITY;
REVOKE ALL ON public.form_contacts FROM anon, authenticated;
GRANT SELECT, INSERT, DELETE ON public.form_contacts TO service_role;

COMMENT ON TABLE public.form_contacts IS
  'Kontakt do zgłaszającego narzędzie przez formularz (ADR-019). Usuwane po 90 dniach. Nie wysyłać do AI.';

-- Wycofanie: DROP TABLE public.form_contacts;
