"""Mechanical part of the move of a JUDO project to Karaf 4.5 and Jakarta. Python 3.9, no dependencies.

    python convert-jakarta.py <project path>            convert; prints one line per changed file
    python convert-jakarta.py --check <project path>... list what is left; exit code 1 when there is something

Converts javax.ws.rs, javax.servlet and javax.xml.bind with their Maven coordinates, and the versions of
Karaf, CXF and the Jackson providers. Every other javax package stays. A second run changes nothing.

Removes the CXF features from every test-features.xml: the integration tests install them, but do not use
them, and CXF 4 does not have all of them.

Not touched: `mvn:` URLs, because features may install the old API for third-party libraries, and lines
with the word `keep-javax`.
"""
import os
import re
import subprocess
import sys

KARAF, CXF = "4.5.1", "4.2.5"
SUFFIXES = (".java", ".hbs", ".xml", ".bnd", ".bndrun", ".cfg", ".properties", ".egl", ".etl", ".eol", ".mustache", ".xjb",
            ".adoc", ".md")
SOURCE_ONLY = (".adoc", ".md")  # documentation: Karaf version only, code samples are edited by hand
SKIP = ("openspec/", ".pi/", ".factorypath")
MARKER = "keep-javax"

PACKAGE = r"(?<![\w./])javax\.(ws\.rs|servlet|xml\.bind)(?![\w-])"
ARTIFACTS = [  # old group, old artifact, new group, new artifact, version
    ("javax.ws.rs", "javax.ws.rs-api", "jakarta.ws.rs", "jakarta.ws.rs-api", "4.0.0"),
    ("javax.servlet", "javax.servlet-api", "jakarta.servlet", "jakarta.servlet-api", "6.1.0"),
    ("javax.servlet", "servlet-api", "jakarta.servlet", "jakarta.servlet-api", "6.1.0"),
    ("javax.xml.bind", "jaxb-api", "jakarta.xml.bind", "jakarta.xml.bind-api", "4.0.6"),
]
OSGI_HTTP = r"org\.osgi\.service\.http\.(HttpService|HttpContext|NamespaceException)\b"
# Version ranges of the old packages in Import-Package. The new range depends on the module.
OLD_RANGE = r"jakarta\.(?:ws\.rs|servlet|xml\.bind)[\w.]*;\s*version=\\?\"?[\[(]?[0-3]\."


def convert_code(line):
    if MARKER in line or "mvn:" in line:
        return line
    if not re.search(r"<(groupId|artifactId)>", line):
        line = re.sub(PACKAGE, r"jakarta.\1", line)
        line = re.sub(r"com\.fasterxml\.jackson\.jaxrs\b", "com.fasterxml.jackson.jakarta.rs", line)
    return re.sub(OSGI_HTTP, r"org.ops4j.pax.web.service.http.\1", line)


def convert_pom(text):
    for old_group, old_artifact, group, artifact, version in ARTIFACTS:
        pattern = (r"<groupId>%s</groupId>(\s*)<artifactId>%s</artifactId>(?:(\s*)<version>([^<]*)</version>)?"
                   % (re.escape(old_group), re.escape(old_artifact)))

        def coordinates(m):
            result = f"<groupId>{group}</groupId>{m[1]}<artifactId>{artifact}</artifactId>"
            return result + (f"{m[2]}<version>{version}</version>" if m[3] else "")
        text = re.sub(pattern, coordinates, text)
    text = re.sub(r"<groupId>com\.fasterxml\.jackson\.jaxrs</groupId>(\s*)<artifactId>jackson-jaxrs-",
                  r"<groupId>com.fasterxml.jackson.jakarta.rs</groupId>\1<artifactId>jackson-jakarta-rs-", text)
    text = text.replace("<artifactId>jackson-module-jaxb-annotations</artifactId>",
                        "<artifactId>jackson-module-jakarta-xmlbind-annotations</artifactId>")
    return re.sub(r"(<cxf[-.]version>)3\.[\d.]+(?=<)", r"\g<1>" + CXF, text)


def convert_karaf(text):
    text = re.sub(r"(<karaf[-.]version>)4\.4\.\d+(?=<)", r"\g<1>" + KARAF, text)
    # constants, defaults and prose: "4.4.7" on a line that names Karaf
    return "\n".join(re.sub(r"(?<![\d.])4\.4\.(?:7|8|14)(?![\d.]*\d)", KARAF, line)
                     if re.search("karaf", line, re.I) and "mvn:" not in line and MARKER not in line else line
                     for line in text.split("\n"))


def convert_test_features(text):
    text = re.sub(r"[ \t]*<repository>mvn:org\.apache\.cxf\.karaf/apache-cxf/[^<]*</repository>[ \t]*\r?\n", "", text)
    return re.sub(r"[ \t]*<feature[^>]*>cxf-[\w-]+</feature>[ \t]*\r?\n", "", text)


def convert(path, text):
    text = convert_karaf(text)
    if path.endswith(SOURCE_ONLY):
        return text
    if path.endswith((".xml", ".hbs")):
        text = convert_pom(text)
    if os.path.basename(path) == "test-features.xml":
        text = convert_test_features(text)
    return "\n".join(convert_code(line) for line in text.split("\n"))


def files(module):
    out = subprocess.run(["git", "-C", module, "ls-files", "-z"], capture_output=True, check=True).stdout.decode()
    for name in out.split("\0"):
        path = os.path.join(module, name)
        if not name.endswith(SUFFIXES) or name.startswith(SKIP) or os.path.islink(path) or not os.path.isfile(path):
            continue
        with open(path, "rb") as f:
            data = f.read()
        try:
            yield name, path, data.decode("utf-8")
        except UnicodeDecodeError:
            if re.search(rb"javax\.(ws\.rs|servlet|xml\.bind)", data):
                print(f"{module}/{name}: not UTF-8, convert by hand", file=sys.stderr)


def leftovers(name, text):
    if name.endswith(SOURCE_ONLY):
        return
    old_group = r"<groupId>javax\.(ws\.rs|servlet|xml\.bind)</groupId>"
    for number, line in enumerate(text.split("\n"), 1):
        if MARKER in line or "mvn:" in line or re.fullmatch(r"\s*<!--.*-->\s*", line):
            continue
        if re.search(PACKAGE, line) or re.search(old_group, line):
            yield number, "old package", line.strip()
        elif re.search(OLD_RANGE, line):
            yield number, "old version range", line.strip()


def main(args):
    check = "--check" in args
    modules = [a for a in args if a != "--check"]
    if not modules or (not check and len(modules) != 1):
        print(__doc__)
        return 2
    found = 0
    for module in modules:
        for name, path, text in files(module):
            if not check:
                new = convert(name, text)
                if new != text:
                    with open(path, "wb") as f:
                        f.write(new.encode("utf-8"))
                    print(f"converted {name}")
                text = new
            for number, reason, line in leftovers(name, text):
                found += 1
                print(f"{module}/{name}:{number}: {reason}: {line[:160]}")
    if found:
        print(f"{found} places need a manual change")
    return 1 if check and found else 0


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
