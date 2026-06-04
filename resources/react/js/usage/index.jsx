import { useState, useEffect, Fragment, useMemo } from 'react';
import {
    Alert,
    Badge,
    Button,
    Card,
    Col,
    Form,
    InputGroup,
    Row,
    Spinner,
} from 'react-bootstrap';
import axios from 'axios';
import dayjs from 'dayjs';
import { FormatMoney } from 'format-money-js';
import Totals from './totals';

import 'dayjs/locale/nl';

dayjs.locale('nl');

const fm = new FormatMoney({
    decimals: 2,
    separator: '.',
    symbol: '€ ',
    decimalPoint: ',',
});

const headers = {
    Accept: 'application/json',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
    Authorization: 'Bearer ' + document.querySelector('meta[name="api-token"]')?.getAttribute('content'),
};

const months = [
    { value: 1, label: 'januari' },
    { value: 2, label: 'februari' },
    { value: 3, label: 'maart' },
    { value: 4, label: 'april' },
    { value: 5, label: 'mei' },
    { value: 6, label: 'juni' },
    { value: 7, label: 'juli' },
    { value: 8, label: 'augustus' },
    { value: 9, label: 'september' },
    { value: 10, label: 'oktober' },
    { value: 11, label: 'november' },
    { value: 12, label: 'december' },
];

const getDefaultPeriod = () => {
    const previousMonth = dayjs().subtract(1, 'month');

    return {
        month: previousMonth.month() + 1,
        year: previousMonth.year(),
    };
};

const parseDecimal = (value) => {
    if (value === null || value === undefined || value === '') {
        return 0;
    }

    if (typeof value === 'number') {
        return value;
    }

    let normalized = String(value).trim();

    if (normalized.includes(',') && normalized.includes('.')) {
        normalized = normalized.replace(/\./g, '').replace(',', '.');
    } else {
        normalized = normalized.replace(',', '.');
    }

    const parsed = parseFloat(normalized);

    return Number.isFinite(parsed) ? parsed : 0;
};

export const formatMoney = (number, decimals = 2) => {
    const value = parseDecimal(number);

    return fm.from(value, { decimals });
};

const UsageComponent = () => {
    const defaultPeriod = useMemo(() => getDefaultPeriod(), []);

    const [companies, setCompanies] = useState([]);
    const [years, setYears] = useState([]);
    const [rows, setRows] = useState([]);

    const [selectedCompanies, setSelectedCompanies] = useState([]);
    const [selectedMonth, setSelectedMonth] = useState(defaultPeriod.month);
    const [selectedYear, setSelectedYear] = useState(defaultPeriod.year);

    const [companySearch, setCompanySearch] = useState('');
    const [companiesLoading, setCompaniesLoading] = useState(false);
    const [usageLoading, setUsageLoading] = useState(false);
    const [error, setError] = useState('');

    useEffect(() => {
        const loadCompanies = async () => {
            setCompaniesLoading(true);
            setError('');

            try {
                const response = await axios.get('/api/v1/usage/companies', { headers });
                setCompanies(response.data || []);
            } catch (error) {
                console.error(error);
                setError('Bedrijven konden niet worden opgehaald.');
            } finally {
                setCompaniesLoading(false);
            }
        };

        loadCompanies();

        const currentYear = new Date().getFullYear();
        const nextYears = [];

        for (let year = currentYear + 1; year >= 2023; year--) {
            nextYears.push(year);
        }

        setYears(nextYears);
    }, []);

    useEffect(() => {
        if (selectedCompanies.length === 0 || !selectedMonth || !selectedYear) {
            setRows([]);
            return;
        }

        const controller = new AbortController();

        const loadUsage = async () => {
            setUsageLoading(true);
            setError('');

            try {
                const response = await axios.get(
                    `/api/v1/usage/${selectedCompanies.join(',')}/${selectedMonth}/${selectedYear}`,
                    {
                        headers,
                        signal: controller.signal,
                    }
                );

                setRows(response.data || []);
            } catch (error) {
                if (axios.isCancel?.(error) || error.name === 'CanceledError') {
                    return;
                }

                console.error(error);
                setRows([]);
                setError('Verbruiksgegevens konden niet worden opgehaald.');
            } finally {
                setUsageLoading(false);
            }
        };

        loadUsage();

        return () => {
            controller.abort();
        };
    }, [selectedCompanies, selectedMonth, selectedYear]);

    const filteredCompanies = useMemo(() => {
        const search = companySearch.trim().toLowerCase();

        if (!search) {
            return companies;
        }

        return companies.filter((company) =>
            company.name?.toLowerCase().includes(search)
        );
    }, [companies, companySearch]);

    const selectedCompanyObjects = useMemo(() => {
        return companies.filter((company) =>
            selectedCompanies.includes(String(company.id))
        );
    }, [companies, selectedCompanies]);

    const selectedMonthLabel = useMemo(() => {
        return months.find((month) => Number(month.value) === Number(selectedMonth))?.label;
    }, [selectedMonth]);

    const toggleCompany = (companyId) => {
        const id = String(companyId);

        setSelectedCompanies((current) => {
            if (current.includes(id)) {
                return current.filter((selectedId) => selectedId !== id);
            }

            return [...current, id];
        });
    };

    const selectVisibleCompanies = () => {
        const visibleIds = filteredCompanies.map((company) => String(company.id));

        setSelectedCompanies((current) => {
            const merged = new Set([...current, ...visibleIds]);
            return Array.from(merged);
        });
    };

    const clearSelectedCompanies = () => {
        setSelectedCompanies([]);
        setRows([]);
    };

    const removeSelectedCompany = (companyId) => {
        const id = String(companyId);

        setSelectedCompanies((current) =>
            current.filter((selectedId) => selectedId !== id)
        );
    };

    const renderDate = (value) => {
        if (value === null || value === undefined || value === '') {
            return '';
        }

        const stringValue = String(value).trim();

        // Unix timestamp in seconds, example: 1711922400
        if (/^\d{10}$/.test(stringValue)) {
            return dayjs.unix(Number(stringValue)).format('DD-MM-YYYY');
        }

        // Unix timestamp in milliseconds, example: 1711922400000
        if (/^\d{13}$/.test(stringValue)) {
            return dayjs(Number(stringValue)).format('DD-MM-YYYY');
        }

        // Normal date string, example: 2026-04-01 or 2026-04-01 00:00:00
        const parsedDate = dayjs(stringValue);

        if (parsedDate.isValid()) {
            return parsedDate.format('DD-MM-YYYY');
        }

        return '';
    };

    const renderSubRow = (usage, index) => {
        const priceNumber = parseDecimal(usage.price);
        const quantityNumber = parseDecimal(usage.quantity);

        const price = formatMoney(priceNumber, 2);

        const quantity = quantityNumber < 0 || !Number.isInteger(quantityNumber)
            ? quantityNumber.toFixed(2)
            : quantityNumber.toFixed(0);

        const total = usage.total !== undefined && usage.total !== null
            ? parseDecimal(usage.total)
            : priceNumber * quantityNumber;

        const daysInMonth = dayjs()
            .month(Number(selectedMonth) - 1)
            .year(Number(selectedYear))
            .daysInMonth();

        let extraText = '';

        if (Number(daysInMonth) !== Number(usage.days_count)) {
            extraText = ` (${usage.days_count} dagen)`;
        }

        const fromDate = renderDate(usage.from_date);
        const toDate = renderDate(usage.to_date);

        return (
            <tr key={`${usage.id ?? index}-row-usage`}>
                <td>
                    <div className="fw-semibold">{usage.description}</div>

                    {extraText && (
                        <div>
                            <small className="text-muted">{extraText}</small>
                        </div>
                    )}

                    {fromDate && toDate && (
                        <div>
                            <small className="text-muted">
                                {fromDate} / {toDate}
                            </small>
                        </div>
                    )}
                </td>

                <td className="text-nowrap">{price} p/st</td>
                <td className="text-end">{quantity}</td>
                <td className="text-end fw-semibold">{formatMoney(total, 2)}</td>
            </tr>
        );
    };

    const renderRow = (row, index) => {
        return (
            <Fragment key={`${row.company}-${index}`}>
                <tr className="bg-primary-subtle">
                    <td colSpan={4} className="bg-primary-subtle">
                        <div className="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div className="fw-semibold">{row.company}</div>
                            <Badge bg="primary" pill>
                                {row.usage?.length ?? 0} regels
                            </Badge>
                        </div>
                    </td>
                </tr>

                {(row.usage ?? []).map((usage, i) => renderSubRow(usage, i))}
            </Fragment>
        );
    };

    return (
        <Fragment>
            <Card className="mt-3 border-0 shadow-sm">
                <Card.Body>
                    <div className="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <h5 className="mb-1">Verbruiksoverzicht</h5>
                            <div className="text-muted">
                                Selecteer één of meerdere bedrijven en kies de periode.
                            </div>
                        </div>

                        {selectedCompanies.length > 0 && (
                            <Badge bg="primary" className="fs-6">
                                {selectedCompanies.length} geselecteerd
                            </Badge>
                        )}
                    </div>

                    {error && (
                        <Alert variant="danger" className="mb-3">
                            {error}
                        </Alert>
                    )}

                    <Form as={Row} className="g-3">
                        <Col lg={6}>
                            <Form.Group controlId="company">
                                <Form.Label>Bedrijf</Form.Label>

                                <InputGroup className="mb-2">
                                    <Form.Control
                                        type="search"
                                        placeholder="Zoek op bedrijfsnaam..."
                                        value={companySearch}
                                        onChange={(e) => setCompanySearch(e.target.value)}
                                    />

                                    {companySearch && (
                                        <Button
                                            variant="outline-secondary"
                                            onClick={() => setCompanySearch('')}
                                        >
                                            Wissen
                                        </Button>
                                    )}
                                </InputGroup>

                                <div className="d-flex flex-wrap gap-2 mb-2">
                                    <Button
                                        variant="outline-primary"
                                        size="sm"
                                        type="button"
                                        onClick={selectVisibleCompanies}
                                        disabled={filteredCompanies.length === 0}
                                    >
                                        Selecteer zichtbaar
                                    </Button>

                                    <Button
                                        variant="outline-secondary"
                                        size="sm"
                                        type="button"
                                        onClick={clearSelectedCompanies}
                                        disabled={selectedCompanies.length === 0}
                                    >
                                        Selectie wissen
                                    </Button>
                                </div>

                                <div
                                    className="border rounded bg-body"
                                    style={{
                                        maxHeight: 260,
                                        overflowY: 'auto',
                                    }}
                                >
                                    {companiesLoading && (
                                        <div className="p-3 text-muted d-flex align-items-center gap-2">
                                            <Spinner animation="border" size="sm" />
                                            Bedrijven laden...
                                        </div>
                                    )}

                                    {!companiesLoading && filteredCompanies.length === 0 && (
                                        <div className="p-3 text-muted">
                                            Geen bedrijven gevonden.
                                        </div>
                                    )}

                                    {!companiesLoading && filteredCompanies.map((company) => {
                                        const isChecked = selectedCompanies.includes(String(company.id));

                                        return (
                                            <label
                                                key={company.id}
                                                className="d-flex align-items-center gap-2 px-3 py-2 border-bottom"
                                                style={{ cursor: 'pointer' }}
                                            >
                                                <Form.Check
                                                    type="checkbox"
                                                    checked={isChecked}
                                                    onChange={() => toggleCompany(company.id)}
                                                />

                                                <span className={isChecked ? 'fw-semibold' : ''}>
                                                    {company.name}
                                                </span>
                                            </label>
                                        );
                                    })}
                                </div>

                                {selectedCompanyObjects.length > 0 && (
                                    <div className="d-flex flex-wrap gap-2 mt-2">
                                        {selectedCompanyObjects.map((company) => (
                                            <Badge
                                                key={company.id}
                                                bg="secondary"
                                                className="d-inline-flex align-items-center gap-2 px-2 py-2"
                                            >
                                                {company.name}

                                                <button
                                                    type="button"
                                                    className="btn-close btn-close-white"
                                                    aria-label={`Verwijder ${company.name}`}
                                                    style={{ fontSize: '0.65rem' }}
                                                    onClick={() => removeSelectedCompany(company.id)}
                                                />
                                            </Badge>
                                        ))}
                                    </div>
                                )}
                            </Form.Group>
                        </Col>

                        <Col md={6} lg={3}>
                            <Form.Group controlId="month">
                                <Form.Label>Maand</Form.Label>
                                <Form.Select
                                    onChange={(e) => setSelectedMonth(Number(e.target.value))}
                                    value={selectedMonth}
                                >
                                    <option value="">Selecteer een maand</option>
                                    {months.map((month) => (
                                        <option key={month.value} value={month.value}>
                                            {month.label}
                                        </option>
                                    ))}
                                </Form.Select>
                            </Form.Group>
                        </Col>

                        <Col md={6} lg={3}>
                            <Form.Group controlId="year">
                                <Form.Label>Jaar</Form.Label>
                                <Form.Select
                                    onChange={(e) => setSelectedYear(Number(e.target.value))}
                                    value={selectedYear}
                                >
                                    <option value="">Kies een jaar</option>
                                    {years.map((year) => (
                                        <option key={year} value={year}>
                                            {year}
                                        </option>
                                    ))}
                                </Form.Select>
                            </Form.Group>
                        </Col>
                    </Form>
                </Card.Body>
            </Card>

            <Row className="mt-3">
                <Col>
                    <Card className="border-0 shadow-sm">
                        <Card.Body className="p-0">
                            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 border-bottom">
                                <div>
                                    <div className="fw-semibold">Resultaat</div>
                                    <div className="text-muted small">
                                        {selectedCompanies.length === 0
                                            ? 'Selecteer eerst één of meerdere bedrijven.'
                                            : `${selectedCompanies.length} bedrijf/bedrijven voor ${selectedMonthLabel} ${selectedYear}`}
                                    </div>
                                </div>

                                {usageLoading && (
                                    <div className="text-muted d-flex align-items-center gap-2">
                                        <Spinner animation="border" size="sm" />
                                        Verbruik laden...
                                    </div>
                                )}
                            </div>

                            {selectedCompanies.length === 0 && (
                                <div className="p-4 text-center text-muted">
                                    Nog geen bedrijven geselecteerd.
                                </div>
                            )}

                            {selectedCompanies.length > 0 && !usageLoading && rows.length === 0 && (
                                <div className="p-4 text-center text-muted">
                                    Geen verbruiksregels gevonden voor deze selectie.
                                </div>
                            )}

                            {rows.length > 0 && (
                                <div className="table-responsive">
                                    <table className="table table-hover border mb-0 align-middle">
                                        <thead className="fw-semibold text-nowrap">
                                        <tr>
                                            <th className="bg-body-secondary">Licentie</th>
                                            <th className="bg-body-secondary">Prijs</th>
                                            <th className="bg-body-secondary text-end">Aantal</th>
                                            <th className="bg-body-secondary text-end">Totaal</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        {rows.map((row, index) => renderRow(row, index))}
                                        </tbody>

                                        <tfoot>
                                        <Totals rows={rows} />
                                        </tfoot>
                                    </table>
                                </div>
                            )}
                        </Card.Body>
                    </Card>
                </Col>
            </Row>
        </Fragment>
    );
};

export default UsageComponent;
