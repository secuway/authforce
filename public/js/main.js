const prefix = '/api/';

XHRrequest = {}

XhrError = (url, response) => {
    console.log('XhrError', url, response)
}

XhrGetRequest = (params, url, eventName) => {
    let request_params = params.join('/');
    let request_url = url.indexOf('/') === 0 ? url : '/' + url;
    let full_url = (prefix + request_url).replaceAll('//', '/');

    XHRrequest[eventName] = $.get(full_url + request_params, (response, success, datatype) => {
        if (eventName !== undefined) $(document).trigger(eventName, {data: response, error: false});
    }).fail((response, error, datatype) => {
        if (datatype !== '' && datatype !== 'abort') XhrError(url, response);

        if (eventName !== undefined) $(document).unbind(eventName);
    });
}

XhrPostRequest = (params, url, eventName) => {
    let request_url = url.indexOf('/') === 0 ? url : '/' + url;
    let full_url = (prefix + request_url).replaceAll('//', '/');

    XHRrequest[eventName] = $.post(full_url, params, (response, success, datatype) => {
        if (eventName !== undefined) $(document).trigger(eventName, {data: response, error: false});
    }).fail((response, error, datatype) => {
        if (datatype !== '' && datatype !== 'abort') XhrError(url, response);

        if (eventName !== undefined) $(document).unbind(eventName);
    });
}
