/* ajax.js - Reusable AJAX functions. Pages call these instead of repeating the request code. */

/* Reads JSON from the server and returns it as an object. */
async function getJson(url) {
  const response = await fetch(url);
  return readJson(response);
}

/* Sends an object to the server as JSON, with the security token from the page. */
async function postJson(url, data) {
  const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const response = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': token },
    body: JSON.stringify(data)
  });
  return readJson(response);
}

/* Parses the answer. If the server reported a problem, its message becomes an Error. */
async function readJson(response) {
  let data;
  try {
    data = JSON.parse(await response.text());
  } catch (error) {
    throw new Error('The server sent an answer we could not read. Try again.');
  }
  if (!response.ok) {
    throw new Error(data.error || data.message || 'Something went wrong. Try again.');
  }
  return data;
}

/* Reads XML with XMLHttpRequest. The browser parses it into a document (responseXML). */
function getXml(url, onSuccess, onError) {
  const request = new XMLHttpRequest();
  request.open('GET', url);
  request.onload = function () {
    if (request.status === 200 && request.responseXML) {
      onSuccess(request.responseXML);
    } else {
      onError();
    }
  };
  request.onerror = onError;
  request.send();
}
