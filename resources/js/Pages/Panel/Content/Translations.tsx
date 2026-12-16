import { Head, Link, useForm } from '@inertiajs/react';
import { useMemo, useState, type FormEvent, type ReactNode } from 'react';
import { Button } from '@/Components/Ui/Button';
import { TextareaField } from '@/Components/Ui/Fields';
import { Badge, Display } from '@/Components/Ui/Typography';
import { t } from '@/i18n';
import { PanelLayout } from '@/Layouts/PanelLayout';

const copy = t.panel.translations;
const common = t.panel.content;

type TranslationLocale = 'es' | 'en';
type Status = 'current' | 'outdated' | 'missing';
type Subject = keyof typeof copy.subjects;

interface FieldRow {
    field: string;
    source: string;
    translations: Record<TranslationLocale, { value: string; status: Status }>;
}

interface TranslatableRecord {
    subject: Subject;
    id: number;
    label: string;
    fields: FieldRow[];
}

const LOCALES: TranslationLocale[] = ['es', 'en'];
const STATUS_TONE = { current: 'beam', outdated: 'car', missing: 'neutral' } as const;

const isPending = (field: FieldRow) => LOCALES.some((locale) => field.translations[locale].status !== 'current');

/** Long texts (Markdown blocks) get a taller box; one-liners stay short. */
const rowsFor = (text: string) => Math.min(18, Math.max(2, Math.ceil(text.length / 70)));

const fieldLabel = (field: string) => (copy.fields as Record<string, string>)[field] ?? field;

/** /painel/traducoes: every editable text, its Portuguese original and the Spanish and English versions. */
export default function Translations({ records }: { records: TranslatableRecord[] }) {
    const [onlyPending, setOnlyPending] = useState(true);

    const groups = useMemo(() => {
        const visible = records
            .map((record) => ({ ...record, fields: onlyPending ? record.fields.filter(isPending) : record.fields }))
            .filter((record) => record.fields.length > 0);
        const bySubject = new Map<Subject, TranslatableRecord[]>();
        for (const record of visible) {
            bySubject.set(record.subject, [...(bySubject.get(record.subject) ?? []), record]);
        }
        return [...bySubject.entries()];
    }, [records, onlyPending]);

    return (
        <>
            <Head title={`${copy.title} · ${t.panel.title}`} />
            <Link href="/painel/conteudo" className="min-h-11 font-semibold underline underline-offset-4">
                ← {common.back}
            </Link>
            <Display as="h1" className="mt-6 text-[clamp(1.8rem,1.2rem+2.4vw,2.8rem)]!">
                {copy.title}
            </Display>
            <p className="mt-3 max-w-[60ch] text-night/70">{copy.lead}</p>

            <fieldset className="mt-8 flex flex-wrap items-center gap-2">
                <legend className="sr-only">{copy.filterLabel}</legend>
                {([true, false] as const).map((pending) => (
                    <button
                        key={String(pending)}
                        type="button"
                        aria-pressed={onlyPending === pending}
                        onClick={() => setOnlyPending(pending)}
                        className="min-h-11 rounded-full border-[1.5px] border-night/30 px-5 font-semibold outline-none focus-visible:ring-2 focus-visible:ring-beam aria-pressed:border-night aria-pressed:bg-night aria-pressed:text-moonlight"
                    >
                        {pending ? copy.filters.pending : copy.filters.all}
                    </button>
                ))}
            </fieldset>

            {groups.length === 0 ? (
                <p className="mt-10 rounded-[22px] border-2 border-dashed border-night/20 p-10 text-center font-script text-2xl text-horizon">
                    {copy.empty}
                </p>
            ) : (
                groups.map(([subject, items]) => (
                    <section key={subject} className="mt-12" aria-labelledby={`group-${subject}`}>
                        <h2
                            id={`group-${subject}`}
                            className="font-display text-lg font-bold tracking-[0.03em] uppercase"
                        >
                            {copy.subjects[subject]}
                        </h2>
                        <ul className="mt-4 divide-y-2 divide-dashed divide-night/12 border-y-2 border-dashed border-night/12">
                            {items.map((record) => (
                                <li key={`${record.subject}-${record.id}`} className="py-6">
                                    <p className="font-semibold break-words">{record.label}</p>
                                    {record.fields.map((field) => (
                                        <FieldEditor key={field.field} record={record} row={field} />
                                    ))}
                                </li>
                            ))}
                        </ul>
                    </section>
                ))
            )}
        </>
    );
}

function FieldEditor({ record, row }: { record: TranslatableRecord; row: FieldRow }) {
    const long = row.source.length > 280;
    return (
        <div className="mt-5">
            <p className="text-sm font-semibold text-horizon">{fieldLabel(row.field)}</p>
            {long ? (
                <details className="mt-2 rounded-2xl bg-night/4 p-4">
                    <summary className="min-h-11 cursor-pointer font-semibold">{copy.showSource}</summary>
                    <p lang="pt-BR" className="mt-3 text-sm whitespace-pre-wrap text-night/80">
                        {row.source}
                    </p>
                </details>
            ) : (
                <p lang="pt-BR" className="mt-2 rounded-2xl bg-night/4 p-4 text-sm whitespace-pre-wrap text-night/80">
                    <span className="sr-only">{copy.source}: </span>
                    {row.source}
                </p>
            )}
            <div className="mt-3 grid gap-4 lg:grid-cols-2">
                {LOCALES.map((locale) => (
                    <TranslationForm key={locale} record={record} row={row} locale={locale} />
                ))}
            </div>
        </div>
    );
}

function TranslationForm({
    record,
    row,
    locale,
}: {
    record: TranslatableRecord;
    row: FieldRow;
    locale: TranslationLocale;
}) {
    const current = row.translations[locale];
    const form = useForm({ field: row.field, locale, value: current.value });

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.put(`/painel/traducoes/${record.subject}/${record.id}`, { preserveScroll: true });
    };

    return (
        <form onSubmit={submit} lang={locale}>
            <div className="flex flex-wrap items-center justify-between gap-2">
                <span className="font-semibold">{copy.locales[locale]}</span>
                <Badge tone={STATUS_TONE[current.status]}>{copy.status[current.status]}</Badge>
            </div>
            {current.status !== 'current' && (
                <p className="mt-1 text-sm text-night/65">{copy.statusHelp[current.status]}</p>
            )}
            <TextareaField
                label={`${fieldLabel(row.field)} · ${copy.locales[locale]}`}
                hideLabel
                className="mt-2"
                rows={rowsFor(row.source)}
                value={form.data.value}
                onChange={(event) => form.setData('value', event.target.value)}
                error={form.errors.value}
            />
            <Button
                type="submit"
                size="sm"
                variant="secondary"
                className="mt-2"
                loading={form.processing}
                disabled={!form.isDirty && current.status === 'current'}
            >
                {copy.save}
            </Button>
        </form>
    );
}

Translations.layout = (page: ReactNode) => <PanelLayout>{page}</PanelLayout>;
