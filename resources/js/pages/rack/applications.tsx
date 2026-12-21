import PageLinks, { type PageInfo } from '@/components/page-links';
import { ApplicantTable, Shell, type Applicant } from '@/components/rack';
export default function Applications({
    queue,
    history,
    pendingCount,
    queuePage,
    historyPage,
}: {
    queue: Applicant[];
    history: Applicant[];
    pendingCount: number;
    queuePage: PageInfo;
    historyPage: PageInfo;
}) {
    return (
        <Shell title="Staff applications">
            <section>
                <h2>
                    Pending review{' '}
                    <b>{new Intl.NumberFormat('en').format(pendingCount)}</b>
                </h2>
                {queue.length ? (
                    <ApplicantTable items={queue} />
                ) : (
                    <p>No applications awaiting review.</p>
                )}
                <PageLinks
                    page={queuePage}
                    parameter="queuePage"
                    label="Pending review pages"
                    preserveScroll
                />
            </section>
            <section>
                <h2>Decision history</h2>
                {history.length ? (
                    <ApplicantTable items={history} />
                ) : (
                    <p>No decisions recorded.</p>
                )}
                <PageLinks
                    page={historyPage}
                    parameter="historyPage"
                    label="Decision history pages"
                    preserveScroll
                />
            </section>
        </Shell>
    );
}
