const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const test = require('node:test');

const keys = ['_yoast_wpseo_focuskw', '_yoast_wpseo_title', '_yoast_wpseo_metadesc'];
const oldValues = Object.fromEntries(keys.map(key => [key, 'Original article']));
const newValues = Object.fromEntries(keys.map(key => [key, 'Hrishikesh article']));

function setup({ fields = newValues, fail = false, accepted = true } = {}) {
  const requests = [];
  const middlewares = [];
  const form = fields && Object.fromEntries(Object.entries(fields).map(([key, value]) => [key.slice(1), { value }]));
  const editor = { getCurrentPostId: () => 9607, getEditedPostAttribute: () => oldValues };
  const wp = {
    data: { select: () => editor, subscribe() {} },
    apiFetch: { use(fn) { middlewares.unshift(fn); } },
  };
  const window = {
    wp, URLSearchParams, setTimeout, clearTimeout,
    cdFeaturedImageGuard: { seoNonce: 'test', ajaxurl: '/admin-ajax.php', restFallback: '/?rest_route=' },
    fetch: async (_url, options) => {
      const body = new URLSearchParams(options.body);
      requests.push(JSON.parse(body.get('values')));
      return { ok: !fail, status: fail ? 500 : 200, json: async () => ({ success: true, data: {
        saved: accepted ? 'yes' : 'no', registry: requests.at(-1),
      } }) };
    },
  };
  vm.runInNewContext(fs.readFileSync(require.resolve('../assets/js/editor-guard.js'), 'utf8'), {
    window, document: { getElementById: id => form && form[id] }, Promise, Object, Number, String,
  });
  function run(options, next) {
    const invoke = middlewares.reduceRight((handler, middleware) => request => middleware(request, handler), next);
    return invoke(options);
  }
  return { run, requests, form };
}

const write = { method: 'POST', path: '/wp/v2/posts/9607', data: { title: 'Article', meta: oldValues } };

test('duplicated post saves Yoast form values even if response resets editor to original SEO', async () => {
  const { run, requests, form } = setup();
  const result = await run(write, async request => {
    assert.deepEqual(JSON.parse(JSON.stringify(request.data.meta)), newValues);
    assert.deepEqual(JSON.parse(JSON.stringify(request.data.cd_yoast_editor_values)), newValues);
    Object.values(form).forEach(field => { field.value = 'Original article'; });
    return { id: 9607 };
  });
  assert.equal(result.id, 9607);
  assert.deepEqual(requests, [newValues]);
  assert.deepEqual(write.data.meta, oldValues, 'caller payload is not mutated');
});

test('explicit empty values stay empty and are confirmed', async () => {
  const empty = Object.fromEntries(keys.map(key => [key, '']));
  const { run, requests } = setup({ fields: empty });
  await run(write, async () => ({ id: 9607 }));
  assert.deepEqual(requests, [empty]);
});

test('falls back to registered metadata when Yoast form is absent', async () => {
  const { run, requests } = setup({ fields: null });
  await run(write, async () => ({ id: 9607 }));
  assert.deepEqual(requests, [oldValues]);
});

test('failed post saves do not independently publish SEO changes', async () => {
  const { run, requests } = setup();
  await assert.rejects(run(write, async () => { throw { code: 'rest_cannot_edit' }; }));
  assert.equal(requests.length, 0);
});

test('failed SEO confirmation rejects save after bounded retries', async () => {
  for (const options of [{ fail: true }, { accepted: false }]) {
    const { run, requests } = setup(options);
    await assert.rejects(run(write, async () => ({ id: 9607 })), error => error.code === 'cd_seo_save_failed');
    assert.equal(requests.length, 3);
  }
});

test('autosaves, other posts and reads do not trigger the SEO guard', async () => {
  const { run, requests } = setup();
  for (const options of [
    { ...write, path: '/wp/v2/posts/9607/autosaves' },
    { ...write, path: '/wp/v2/posts/123' },
    { ...write, method: 'GET' },
  ]) {
    await run(options, async request => { assert.equal(request, options); return {}; });
  }
  assert.equal(requests.length, 0);
});

test('plain-permalink REST fallback still captures and confirms SEO', async () => {
  const { run, requests } = setup();
  await run({ ...write, path: undefined, url: '/?rest_route=%2Fwp%2Fv2%2Fposts%2F9607' }, async request => {
    assert.deepEqual(JSON.parse(JSON.stringify(request.data.cd_yoast_editor_values)), newValues);
    return { id: 9607 };
  });
  assert.equal(requests.length, 1);
});

test('confirmed REST save avoids a second SEO write racing the metabox', async () => {
  const { run, requests } = setup();
  const response = { id: 9607, cd_yoast_editor_values: newValues };
  assert.equal(await run(write, async () => response), response);
  assert.equal(requests.length, 0);
});

test('server-confirmed sanitized text does not create a false save failure', async () => {
  const { run, requests } = setup({ fields: { ...newValues, _yoast_wpseo_title: 'Hrishikesh  article' } });
  const response = { id: 9607, cd_yoast_editor_values: newValues, cd_yoast_editor_saved: true };
  assert.equal(await run(write, async () => response), response);
  assert.equal(requests.length, 0);
});
