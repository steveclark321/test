
const CONTACT_EMAIL = process.env.CONTACT_EMAIL || 'info@keanebuilderconsulting.com';
function json(res, status, body) {
  res.statusCode = status;
  res.setHeader('Content-Type', 'application/json; charset=utf-8');
  res.setHeader('X-Content-Type-Options', 'nosniff');
  res.end(JSON.stringify(body));
}
function readBody(req) {
  return new Promise((resolve, reject) => {
    const chunks = [];
    req.on('data', (c) => chunks.push(c));
    req.on('end', () => {
      const raw = Buffer.concat(chunks).toString('utf8');
      if (!raw) return resolve({});
      try { resolve(JSON.parse(raw)); } catch { reject(new Error('Invalid JSON body')); }
    });
    req.on('error', reject);
  });
}
function clean(value, max = 500) {
  return String(value ?? '').replace(/<[^>]*>/g, '').trim().slice(0, max);
}
async function deliver(subject, text, replyTo) {
  if (process.env.RESEND_API_KEY) {
    const from = process.env.FROM_EMAIL || 'KEANE BUILDER Website <onboarding@resend.dev>';
    const r = await fetch('https://api.resend.com/emails', {
      method: 'POST',
      headers: { Authorization: `Bearer ${process.env.RESEND_API_KEY}`, 'Content-Type': 'application/json' },
      body: JSON.stringify({ from, to: [CONTACT_EMAIL], subject, text, reply_to: replyTo || undefined }),
    });
    if (!r.ok) throw new Error(`Email provider error: ${await r.text()}`);
    return;
  }
  const r = await fetch(`https://formsubmit.co/ajax/${encodeURIComponent(CONTACT_EMAIL)}`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ _subject: subject, message: text, email: replyTo || CONTACT_EMAIL, _template: 'table' }),
  });
  if (!r.ok) throw new Error(`Form delivery error: ${await r.text()}`);
}

module.exports = async function handler(req, res) {
  if (req.method !== 'POST') return json(res, 405, { success: false, message: 'Method not allowed.' });
  let data; try { data = await readBody(req); } catch { return json(res, 400, { success: false, message: 'Invalid request body.' }); }
  if (clean(data.website_url, 200)) return json(res, 200, { success: true, message: 'Thank you. Your message has been received.' });
  const fields = {
    full_name: clean(data.full_name, 120),
    company_name: clean(data.company_name, 160),
    email: clean(data.email, 160),
    phone: clean(data.phone, 40),
    project_location: clean(data.project_location, 200),
    project_type: clean(data.project_type, 120),
    project_description: clean(data.project_description, 3000),
    preferred_contact: clean(data.preferred_contact, 40),
  };
  if (!fields.full_name || !fields.email || !fields.project_location || !fields.project_type || !fields.project_description || !fields.preferred_contact) {
    return json(res, 422, { success: false, message: 'Please complete all required enquiry fields.' });
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fields.email)) return json(res, 422, { success: false, message: 'Please enter a valid email address.' });
  const text = [
    'New project enquiry from the KEANE BUILDER CONSULTING LLC website.', '',
    `Full Name: ${fields.full_name}`, `Company Name: ${fields.company_name || '—'}`, `Email: ${fields.email}`,
    `Phone: ${fields.phone || '—'}`, `Project Location: ${fields.project_location}`, `Type of Project: ${fields.project_type}`,
    `Preferred Contact Method: ${fields.preferred_contact}`, `Project Description: ${fields.project_description}`,
  ].join('\n');
  try {
    await deliver(`Project Enquiry — ${fields.full_name}`, text, fields.email);
    return json(res, 200, { success: true, message: 'Thank you. Your project enquiry has been submitted. We will follow up shortly.' });
  } catch (err) {
    console.error(err);
    return json(res, 500, { success: false, message: 'Unable to process your enquiry right now. Please email info@keanebuilderconsulting.com.' });
  }
};
