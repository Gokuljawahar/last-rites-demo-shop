import json
import sys
import urllib.request

SHOP = sys.argv[1]


def send(totals):
    req = urllib.request.Request(SHOP + "/cashups/importTill", json.dumps(totals).encode(), method="POST")
    return urllib.request.urlopen(req).status
