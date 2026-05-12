/**
 * Vercel sunucusuz iletişim uç noktası.
 * Ortam değişkeni: WEB3FORMS_ACCESS_KEY (https://web3forms.com — ücretsiz anahtar)
 */

const WEB3FORMS_URL = 'https://api.web3forms.com/submit';

function redirect(res, location) {
  res.statusCode = 302;
  res.setHeader('Location', location);
  res.end();
}

function readRawBody(req) {
  return new Promise(function (resolve, reject) {
    var chunks = [];
    req.on('data', function (chunk) {
      chunks.push(chunk);
    });
    req.on('end', function () {
      resolve(Buffer.concat(chunks).toString('utf8'));
    });
    req.on('error', reject);
  });
}

function paramsFromRequest(req, raw) {
  if (raw && raw.length) {
    return new URLSearchParams(raw);
  }
  if (req.body && typeof req.body === 'string') {
    return new URLSearchParams(req.body);
  }
  if (req.body && Buffer.isBuffer(req.body)) {
    return new URLSearchParams(req.body.toString('utf8'));
  }
  if (req.body && typeof req.body === 'object') {
    var p = new URLSearchParams();
    Object.keys(req.body).forEach(function (k) {
      var v = req.body[k];
      if (Array.isArray(v)) {
        v.forEach(function (x) {
          p.append(k, String(x));
        });
      } else {
        p.set(k, v == null ? '' : String(v));
      }
    });
    return p;
  }
  return new URLSearchParams('');
}

module.exports = async function handler(req, res) {
  if (req.method !== 'POST') {
    return redirect(res, '/');
  }

  var accessKey = process.env.WEB3FORMS_ACCESS_KEY;
  if (!accessKey || typeof accessKey !== 'string') {
    return redirect(res, '/?contact=config#iletisim');
  }

  var raw = '';
  try {
    raw = await readRawBody(req);
  } catch (e) {
    return redirect(res, '/?contact=err#iletisim');
  }

  var params = paramsFromRequest(req, raw);
  var hp = (params.get('hp_company') || '').trim();
  if (hp !== '') {
    return redirect(res, '/');
  }

  var name = (params.get('name') || '').trim();
  var email = (params.get('email') || '').trim();
  var message = (params.get('message') || '').trim();

  if (!name || name.length > 120) {
    return redirect(res, '/?contact=err#iletisim');
  }

  if (!email || email.length > 254 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    return redirect(res, '/?contact=err#iletisim');
  }

  if (!message || message.length > 4000) {
    return redirect(res, '/?contact=err#iletisim');
  }

  var safeName = name.replace(/[\r\n]+/g, ' ');
  var payload = {
    access_key: accessKey,
    subject: 'Web sitesi iletişim: ' + safeName,
    name: name,
    email: email,
    message: 'Gönderen: ' + name + '\nE-posta: ' + email + '\n\n' + message,
  };

  var resp;
  try {
    resp = await fetch(WEB3FORMS_URL, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(payload),
    });
  } catch (e) {
    return redirect(res, '/?contact=err#iletisim');
  }

  var json;
  try {
    json = await resp.json();
  } catch (e) {
    return redirect(res, '/?contact=err#iletisim');
  }

  if (json && json.success === true) {
    return redirect(res, '/?contact=ok#iletisim');
  }

  return redirect(res, '/?contact=err#iletisim');
};
