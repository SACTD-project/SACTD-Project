ALTER TABLE events
    MODIFY COLUMN event_date DATE NULL DEFAULT NULL,
    ADD COLUMN location VARCHAR(255) NOT NULL DEFAULT 'SACTD, Meepe, Padukka, Sri Lanka' AFTER event_date;

INSERT INTO events (title, event_date, location, description, main_image, is_visible)
VALUES (
    'Strengthening Research Partnerships: RESEARCHX Fellows Connect in Islamabad',
    NULL,
    'Islamabad, Pakistan',
    'As part of the RESEARCHX Fellowship Programme 2026, a social gathering was hosted at the Sri Lanka High Commission in Islamabad for participants representing academic and teacher training institutions across Pakistan.

The gathering was graciously hosted by H.E. Rear Admiral (Retd.) Fred Senevirathne, High Commissioner of Sri Lanka to Pakistan, and joined virtually by Mr. H.T. Kamal Pathmasiri, Director General of SACTD, together with members of the SACTD senior management. The event was coordinated by Mr. Christy Ruban, Minister at the Sri Lanka High Commission.

Beyond providing an opportunity for fellowship and cultural exchange, the gathering celebrated the growing connections among researchers from Pakistan and Sri Lanka, reinforcing the spirit of regional collaboration, knowledge sharing, and academic partnership that underpins the RESEARCHX initiative.

SACTD, as the only Category 2 Centre on Teacher Professional Development under the Auspices of UNESCO, remains committed to building bridges among South Asian researchers and fostering a vibrant regional community of educational research and innovation.

#SACTD #RESEARCHX2026 #SouthAsianResearch #ResearchPartnerships #RegionalCollaboration #EducationResearch #UNESCO #slhcislamabad',
    'img/event-1.jpg',
    1
);
