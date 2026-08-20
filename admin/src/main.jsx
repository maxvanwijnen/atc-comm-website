import { useEffect, useMemo, useState } from 'react';
import { createRoot } from 'react-dom/client';

function parseServerDate(value) {
	if (!value) {
		return null;
	}

	return new Date(String(value).replace(' ', 'T'));
}

function formatDate(value) {
	const date = parseServerDate(value);
	if (!date || Number.isNaN(date.getTime())) {
		return '-';
	}

	return new Intl.DateTimeFormat('nl-NL', {
		day: '2-digit',
		month: '2-digit',
		year: 'numeric'
	}).format(date);
}

function formatDateTime(value) {
	const date = parseServerDate(value);
	if (!date || Number.isNaN(date.getTime())) {
		return '-';
	}

	return new Intl.DateTimeFormat('nl-NL', {
		day: '2-digit',
		month: '2-digit',
		year: 'numeric',
		hour: '2-digit',
		minute: '2-digit'
	}).format(date);
}

function formatTimeRange(startValue, endValue) {
	const start = parseServerDate(startValue);
	const end = parseServerDate(endValue);
	if (!start || !end || Number.isNaN(start.getTime()) || Number.isNaN(end.getTime())) {
		return '-';
	}

	const formatter = new Intl.DateTimeFormat('nl-NL', {
		hour: '2-digit',
		minute: '2-digit'
	});

	return `${formatter.format(start)} - ${formatter.format(end)}`;
}

function StatCard({ label, value, accent }) {
	return (
		<div className={`timelineStatCard ${accent}`}>
			<div className="timelineStatValue">{value}</div>
			<div className="timelineStatLabel">{label}</div>
		</div>
	);
}

function InfoRow({ label, value }) {
	if (!value && value !== 0) {
		return null;
	}

	return (
		<div className="timelineInfoRow">
			<dt>{label}</dt>
			<dd>{value}</dd>
		</div>
	);
}

function CandidateCard({ candidate }) {
	return (
		<div className="timelineCandidateCard">
			<div className="timelineCandidateName">{candidate.name || 'Onbekende kandidaat'}</div>
			<dl className="timelineInfoList">
				<InfoRow label="Kandidaat ID" value={candidate.id} />
				<InfoRow label="Geboortedatum" value={formatDate(candidate.dob)} />
				<InfoRow label="Adres" value={candidate.address} />
				<InfoRow label="Plaats" value={candidate.city} />
				<InfoRow label="Land licentieregistratie" value={candidate.countryLicReg} />
				<InfoRow label="Vliegschool ID" value={candidate.flightSchoolId} />
			</dl>
		</div>
	);
}

function EventCard({ event }) {
	const isBooked = event.type === 'reservation';
	const [collapsed, setCollapsed] = useState(true);
	const flightSchool = event.flightSchool || null;
	const accountType = flightSchool && flightSchool.accountType === 'student' ? 'Student account' : 'Vliegschool account';
	const contactName = [flightSchool ? flightSchool.firstName : '', flightSchool ? flightSchool.lastName : ''].filter(Boolean).join(' ');
	const fullAddress = [flightSchool ? flightSchool.address : '', [flightSchool ? flightSchool.zipCode : '', flightSchool ? flightSchool.city : ''].filter(Boolean).join(' ')]
		.filter(Boolean)
		.join(', ');

	return (
		<div className={`timelineItem ${isBooked ? 'isBooked' : 'isAvailable'}`}>
			<div className="timelineRail">
				<div className="timelineDot"></div>
			</div>
			<div className="timelineCard">
				<div className="timelineCardHeader" onClick={() => setCollapsed(!collapsed)}>
					<div>
						<div className="timelineEyebrow">Event #{event.id} · {isBooked ? 'Geboekt' : 'Beschikbaar'}</div>
						<h2>{event.title || (isBooked ? 'Geboekt event' : 'Beschikbaar event')}</h2>
						<div className="timelineBadges">
							<span className={`timelineBadge ${isBooked ? 'booked' : 'available'}`}>{event.type}</span>
							{event.candidates.length > 0 && <span className="timelineBadge neutral">{event.candidates.length} kandidaat{event.candidates.length === 1 ? '' : 'en'}</span>}
						</div>
					</div>
					<div className="timelineDateCard">
						<div className="timelineDateMain">{formatDate(event.startEvent)}</div>
						<div className="timelineDateSub">{formatTimeRange(event.startEvent, event.endEvent)}</div>
					</div>
					<div className={`timelineCollapseIcon ${collapsed ? 'collapsed' : 'expanded'}`}>
						<span>{collapsed ? '+' : '−'}</span>
					</div>
				</div>

				{!collapsed && (
					<div className="timelinePanels">
					<div className="timelinePanel">
						<h3>Event details</h3>
						<dl className="timelineInfoList">
							<InfoRow label="Type" value={event.type} />
							<InfoRow label="Start" value={formatDateTime(event.startEvent)} />
							<InfoRow label="Einde" value={formatDateTime(event.endEvent)} />
							<InfoRow label="Klant ID" value={event.customerId} />
						</dl>
					</div>

					<div className="timelinePanel">
						<h3>{isBooked ? (flightSchool && flightSchool.accountType === 'student' ? 'Student informatie' : 'Vliegschool informatie') : 'Status'}</h3>
						{isBooked && flightSchool ? (
							<dl className="timelineInfoList">
								<InfoRow label="Account type" value={accountType} />
								<InfoRow label="Naam" value={flightSchool.name} />
								<InfoRow label="Contactpersoon" value={contactName} />
								<InfoRow label="E-mail" value={flightSchool.email} />
								<InfoRow label="Telefoon" value={flightSchool.phone} />
								<InfoRow label="Adres" value={fullAddress} />
								<InfoRow label="Land" value={flightSchool.country} />
							</dl>
						) : (
							<div className="timelineSubtleText">
								{isBooked ? 'Geen gekoppelde accountinformatie gevonden.' : 'Deze periode is nog beschikbaar en heeft nog geen boekingsgegevens.'}
							</div>
						)}
					</div>
					</div>
				)}

				{!collapsed && (
					<div className="timelineCandidateSection">
						<div className="timelineSectionHeader">
							<h3>Kandidaat informatie</h3>
							{event.candidates.length > 0 && <span className="timelineSectionBadge">{event.candidates.length}</span>}
						</div>
						{event.candidates.length === 0 ? (
							<div className="timelineEmptyInline">
								{isBooked ? 'Geen kandidaatrecords gevonden voor dit geboekte event.' : 'Geen kandidaten gekoppeld aan een beschikbaar event.'}
							</div>
						) : (
							<div className="timelineCandidateGrid">
								{event.candidates.map((candidate) => (
									<CandidateCard key={candidate.id} candidate={candidate} />
								))}
							</div>
						)}
					</div>
				)}
			</div>
		</div>
	);
}

function CalendarTimelineApp() {
	const config = window.calendarTimelineConfig || {};
	const [typeFilter, setTypeFilter] = useState(config.initialType || '');
	const [searchInput, setSearchInput] = useState(config.initialQuery || '');
	const [searchQuery, setSearchQuery] = useState(config.initialQuery || '');
	const [startDate, setStartDate] = useState(config.initialStartDate || '');
	const [endDate, setEndDate] = useState(config.initialEndDate || '');
	const [events, setEvents] = useState([]);
	const [meta, setMeta] = useState({ total: 0, availableCount: 0, reservationCount: 0, type: '', query: '' });
	const [loading, setLoading] = useState(true);
	const [error, setError] = useState('');

	useEffect(() => {
		const timer = window.setTimeout(() => {
			setSearchQuery(searchInput.trim());
		}, 250);

		return () => window.clearTimeout(timer);
	}, [searchInput]);

	useEffect(() => {
		const params = new URLSearchParams();
		if (typeFilter) {
			params.set('type', typeFilter);
		}
		if (searchQuery) {
			params.set('q', searchQuery);
		}
		if (startDate) {
			params.set('start_date', startDate);
		}
		if (endDate) {
			params.set('end_date', endDate);
		}

		const nextUrl = `${config.overviewUrl}${params.toString() ? `&${params.toString()}` : ''}`;
		window.history.replaceState({}, '', nextUrl);

		let cancelled = false;
		setLoading(true);
		setError('');

		fetch(`${config.endpoint}${params.toString() ? `?${params.toString()}` : ''}`, {
			credentials: 'same-origin'
		})
			.then(async (response) => {
				const payload = await response.json();
				if (!response.ok || payload.error) {
					throw new Error(payload.message || 'Het laden van de timeline is mislukt.');
				}
				return payload;
			})
			.then((payload) => {
				if (cancelled) {
					return;
				}
				setEvents(payload.events || []);
				setMeta(payload.meta || { total: 0, availableCount: 0, reservationCount: 0, type: '', query: '' });
			})
			.catch((fetchError) => {
				if (cancelled) {
					return;
				}
				setError(fetchError.message || 'Onbekende fout');
				setEvents([]);
			})
			.finally(() => {
				if (!cancelled) {
					setLoading(false);
				}
			});

		return () => {
			cancelled = true;
		};
	}, [typeFilter, searchQuery, startDate, endDate]);

	const activeFilterLabel = useMemo(() => {
		if (typeFilter === 'available') {
			return 'Beschikbaar';
		}
		if (typeFilter === 'reservation') {
			return 'Geboekt';
		}
		return 'Alle events';
	}, [typeFilter]);

	return (
		<div className="timelineAppShell">
			<div className="timelineHero">
				<div className="timelineHeroContent">
					<a className="blueButton" href={config.adminHomeUrl}>Terug</a>
					<div className="timelineHeroEyebrow">Admin kalender overzicht</div>
					<h1>Kalender timeline</h1>
					<p>Bekijk alle beschikbare en geboekte periodes in een moderne verticale timeline. Zoek direct op kandidaat en open snel de bestaande kalenderweergave.</p>
					<div className="timelineHeroActions">
						<a className="timelineSecondaryLink" href={config.calendarUrl}>Open kalender</a>
					</div>
				</div>
				<div className="timelineStatGrid">
					<StatCard label="Totaal zichtbaar" value={meta.total || 0} accent="accentPrimary" />
					<StatCard label="Beschikbaar" value={meta.availableCount || 0} accent="accentAvailable" />
					<StatCard label="Geboekt" value={meta.reservationCount || 0} accent="accentBooked" />
				</div>
			</div>

			<div className="timelineToolbarCard">
				<div className="timelineSearchWrap">
					<label htmlFor="candidate-search">Zoek op kandidaat, vliegschool of contactpersoon</label>
					<input
						id="candidate-search"
						type="text"
						value={searchInput}
						onChange={(event) => setSearchInput(event.target.value)}
						placeholder="Bijvoorbeeld naam van kandidaat, vliegschool of contactpersoon"
					/>
				</div>
				<div className="timelineDateFilterWrap">
					<label htmlFor="date-start">Van datum</label>
					<input
						id="date-start"
						type="date"
						value={startDate}
						onChange={(event) => setStartDate(event.target.value)}
					/>
					<label htmlFor="date-end">Tot datum</label>
					<input
						id="date-end"
						type="date"
						value={endDate}
						onChange={(event) => setEndDate(event.target.value)}
					/>
				</div>
				<div className="timelineFilterWrap">
					<button type="button" className={`timelineFilterButton ${typeFilter === '' ? 'active' : ''}`} onClick={() => setTypeFilter('')}>Alles</button>
					<button type="button" className={`timelineFilterButton ${typeFilter === 'available' ? 'active' : ''}`} onClick={() => setTypeFilter('available')}>Beschikbaar</button>
					<button type="button" className={`timelineFilterButton ${typeFilter === 'reservation' ? 'active' : ''}`} onClick={() => setTypeFilter('reservation')}>Geboekt</button>
				</div>
				<div className="timelineToolbarMeta">
					<span>{activeFilterLabel}</span>
					{searchQuery && <span>Zoekterm: "{searchQuery}"</span>}
					{(startDate || endDate) && <span>Datum: {startDate || '...'} t/m {endDate || '...'}</span>}
				</div>
			</div>

			{loading && (
				<div className="timelineStateCard">Timeline wordt geladen...</div>
			)}

			{!loading && error && (
				<div className="timelineStateCard error">{error}</div>
			)}

			{!loading && !error && events.length === 0 && (
				<div className="timelineStateCard">Er zijn geen events gevonden voor deze selectie.</div>
			)}

			{!loading && !error && events.length > 0 && (
				<div className="timelineList">
					{events.map((event) => (
						<EventCard key={event.id} event={event} />
					))}
				</div>
			)}
		</div>
	);
}

const mountNode = document.getElementById('calendarTimelineReactRoot');
if (mountNode) {
	createRoot(mountNode).render(<CalendarTimelineApp />);
}
